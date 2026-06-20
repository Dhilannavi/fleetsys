from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Optional
import pandas as pd
import pulp as pl
import uvicorn

app = FastAPI(
    title="DEA API",
    description="Microservice untuk Data Envelopment Analysis (DEA) BCC Input-Oriented",
    version="1.0.0"
)

# Pydantic models for request payload
class DMUItem(BaseModel):
    armada_id: int
    dmu_name: str
    input_val: float
    output1_val: float
    output2_val: float

class DEARequest(BaseModel):
    dmus: List[DMUItem]

class DEAResult(BaseModel):
    DMU: str
    Efisiensi: float
    Status: str
    Peers: str
    Slack_Input: float
    Slack_Output1: float
    Slack_Output2: float

# DEA BCC Input-Orientasi function
def dea_bcc_input_orientasi(x: List[float], y1: List[float], y2: List[float], names: List[str]) -> List[dict]:
    n = len(x)
    results = []

    for k in range(n):
        prob = pl.LpProblem(f"DEA_{names[k]}", pl.LpMinimize)

        # Variabel: theta (efisiensi) dan lambda (bobot)
        theta = pl.LpVariable("theta", lowBound=0, upBound=1, cat='Continuous')
        lamda = [pl.LpVariable(f"lamda_{j}", lowBound=0, cat='Continuous') for j in range(n)]

        # Fungsi tujuan: minimisasi theta
        prob += theta

        # Kendala input
        prob += pl.lpSum(lamda[j] * x[j] for j in range(n)) <= theta * x[k]

        # Kendala output 1
        prob += pl.lpSum(lamda[j] * y1[j] for j in range(n)) >= y1[k]

        # Kendala output 2
        prob += pl.lpSum(lamda[j] * y2[j] for j in range(n)) >= y2[k]

        # Kendala VRS (convexity)
        prob += pl.lpSum(lamda[j] for j in range(n)) == 1

        # Solusi
        prob.solve(pl.PULP_CBC_CMD(msg=False))

        theta_val = pl.value(theta)
        status = pl.LpStatus[prob.status]

        # Hitung slack
        input_lhs  = sum(pl.value(lamda[j]) * x[j]  for j in range(n))
        input_target = theta_val * x[k]
        slack_input = input_target - input_lhs

        output1_lhs  = sum(pl.value(lamda[j]) * y1[j] for j in range(n))
        slack_output1 = output1_lhs - y1[k]

        output2_lhs  = sum(pl.value(lamda[j]) * y2[j] for j in range(n))
        slack_output2 = output2_lhs - y2[k]

        # ── Hitung Peers ──────────────────────────────────────────────────────
        # Peers adalah DMU-DMU dengan lambda > 0 (threshold 0.001 untuk menghindari
        # nilai floating-point yang sangat kecil). Untuk DMU yang efisien (theta ≈ 1),
        # peer-nya adalah dirinya sendiri. Untuk yang tidak efisien, peer-nya adalah
        # DMU-DMU efisien yang membentuk frontier referensi.
        LAMBDA_THRESHOLD = 0.001
        peer_names = []
        for j in range(n):
            lam_val = pl.value(lamda[j])
            if lam_val is not None and lam_val > LAMBDA_THRESHOLD:
                peer_names.append(names[j])

        # Jika DMU itu sendiri sudah efisien (theta == 1), tetap tampilkan namanya
        # sebagai peer (self-referencing efficient frontier).
        peers_str = ", ".join(peer_names) if peer_names else names[k]

        results.append({
            'DMU': names[k],
            'Efisiensi': round(theta_val, 4) if theta_val is not None else 0.0,
            'Status': status,
            'Peers': peers_str,
            'Slack_Input': round(slack_input, 4),
            'Slack_Output1': round(slack_output1, 4),
            'Slack_Output2': round(slack_output2, 4),
        })

    return results

@app.post("/calculate", response_model=List[DEAResult])
def calculate_dea(payload: DEARequest):
    if len(payload.dmus) < 2:
        raise HTTPException(status_code=400, detail="Minimal 2 DMU diperlukan untuk analisis DEA.")
        
    x = [dmu.input_val for dmu in payload.dmus]
    y1 = [dmu.output1_val for dmu in payload.dmus]
    y2 = [dmu.output2_val for dmu in payload.dmus]
    names = [dmu.dmu_name for dmu in payload.dmus]
    
    try:
        results = dea_bcc_input_orientasi(x, y1, y2, names)
        return results
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

if __name__ == "__main__":
    uvicorn.run("stapp:app", host="0.0.0.0", port=8001, reload=True)