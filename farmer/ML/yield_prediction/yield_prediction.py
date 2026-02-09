import sys
import os
import warnings
import pickle
import numpy as np
import csv

import plotly.graph_objects as go
import plotly.express as px

warnings.filterwarnings("ignore")

# ---------- PATHS ----------
BASE = r"E:/xampp/htdocs/agriculture-portal-main/farmer/ML/yield_prediction/"
PLOT_DIR = os.path.join(BASE, "plots")
os.makedirs(PLOT_DIR, exist_ok=True)

CSV_PATH = os.path.join(BASE, "karnataka_official_crop_production_1997_2023.csv")

# ---------- LOAD MODELS ----------
encoder = pickle.load(open(os.path.join(BASE, "encoder.pkl"), "rb"))

model_rf  = pickle.load(open(os.path.join(BASE, "model_rf.pkl"), "rb"))
model_xgb = pickle.load(open(os.path.join(BASE, "model_xgb.pkl"), "rb"))
model_lgb = pickle.load(open(os.path.join(BASE, "model_lgb.pkl"), "rb"))
model_cat = pickle.load(open(os.path.join(BASE, "model_cat.pkl"), "rb"))

# ---------- READ INPUT FROM PHP ----------
state    = sys.argv[1]
district = sys.argv[2]
season   = sys.argv[3]
sel_crop = sys.argv[4]
area     = float(sys.argv[5])

# ---------- NORMALIZE DISTRICT ----------
def norm_district(name: str) -> str:
    return name.strip().upper().replace(" ", "_")

# ---------- LOAD AVAILABLE CROPS ----------
crop_set = set()

try:
    with open(CSV_PATH, newline="", encoding="utf-8") as f:
        reader = csv.DictReader(f)
        for row in reader:
            if row["State"].strip() != state: continue
            if norm_district(row["District"]) != district: continue
            if row["Season"].strip() != season: continue

            crop_set.add(row["Crop"].strip())

except Exception:
    crop_set = set()

crop_list = sorted(crop_set)

if sel_crop not in crop_list:
    crop_list.append(sel_crop)

if not crop_list:
    crop_list = [sel_crop]

# ---------- PREDICT ----------
crop_names = []
crop_preds = []
selected_pred = None

for crop in crop_list:
    try:
        cat_input = encoder.transform([[state, district, season, crop]])
    except:
        continue

    final_input = np.hstack((cat_input, [[area]]))

    p_rf  = model_rf.predict(final_input)[0]
    p_xgb = model_xgb.predict(final_input)[0]
    p_lgb = model_lgb.predict(final_input)[0]
    p_cat = model_cat.predict(final_input)[0]

    final_pred = (
        p_rf * 0.15 +
        p_xgb * 0.35 +
        p_lgb * 0.25 +
        p_cat * 0.25
    )

    crop_names.append(crop)
    crop_preds.append(final_pred)

    if crop == sel_crop:
        selected_pred = final_pred

# fallback
if selected_pred is None:
    cat_input = encoder.transform([[state, district, season, sel_crop]])
    final_input = np.hstack((cat_input, [[area]]))

    p_rf  = model_rf.predict(final_input)[0]
    p_xgb = model_xgb.predict(final_input)[0]
    p_lgb = model_lgb.predict(final_input)[0]
    p_cat = model_cat.predict(final_input)[0]

    selected_pred = (
        p_rf * 0.15 +
        p_xgb * 0.35 +
        p_lgb * 0.25 +
        p_cat * 0.25
    )

# ---------- UNIQUE COLORS (USING PX BOLD PALETTE) ----------
palette = px.colors.qualitative.Bold
colors = [palette[i % len(palette)] for i in range(len(crop_names))]

# =========================================================
# 1️⃣  3D LINE CHART — UNIQUE COLOR PER CROP
# =========================================================
fig1 = go.Figure()

for i, crop in enumerate(crop_names):
    fig1.add_trace(go.Scatter3d(
        x=[i],
        y=[0],
        z=[crop_preds[i]],
        mode='markers',
        marker=dict(size=7, color=colors[i]),
        name=crop,
        hovertemplate=f"<b>{crop}</b><br>Yield: {crop_preds[i]:.2f} Quintal<extra></extra>"
    ))

fig1.update_layout(
    title=f"3D Yield Prediction for All Crops<br>{district} — {season}",
    scene=dict(
        xaxis=dict(
            tickmode='array',
            tickvals=list(range(len(crop_names))),
            ticktext=crop_names
        ),
        yaxis_title="(fixed)",
        zaxis_title="Yield (Quintal)"
    ),
    margin=dict(l=0, r=0, t=50, b=0)
)

fig1.write_html(os.path.join(PLOT_DIR, "all_crops.html"),
                include_plotlyjs="cdn", full_html=True)

# =========================================================
# 2️⃣  3D BAR CHART — Mesh3D (Unique Color for Each Bar)
# =========================================================
fig4 = go.Figure()

bw, bd = 0.4, 0.4

for i, (crop, height) in enumerate(zip(crop_names, crop_preds)):
    x0 = i

    fig4.add_trace(go.Mesh3d(
        x=[x0, x0+bw, x0+bw, x0, x0, x0+bw, x0+bw, x0],
        y=[0, 0, bd, bd, 0, 0, bd, bd],
        z=[0, 0, 0, 0, height, height, height, height],
        color=colors[i],
        opacity=0.9,
        name=crop,
        hovertemplate=f"<b>{crop}</b><br>Yield: {height:.2f} Quintal<extra></extra>"
    ))

fig4.update_layout(
    title=f"3D Bar Chart — Crop Yield Comparison<br>{district} — {season}",
    scene=dict(
        xaxis=dict(
            tickmode='array',
            tickvals=list(range(len(crop_names))),
            ticktext=crop_names,
            title="Crop"
        ),
        yaxis_title="(fixed)",
        zaxis_title="Yield (Quintal)"
    ),
    margin=dict(l=0, r=0, t=50, b=0)
)

fig4.write_html(os.path.join(PLOT_DIR, "bar_chart.html"),
                include_plotlyjs="cdn", full_html=True)

# =========================================================
# 3️⃣  DONUT PIE CHART — Colored by Crop
# =========================================================
fig3 = go.Figure(go.Pie(
    labels=crop_names,
    values=crop_preds,
    hole=0.45,
    marker=dict(colors=colors),
    hovertemplate="<b>%{label}</b><br>Yield: %{value:.2f}<extra></extra>"
))

fig3.update_layout(
    title=f"Crop-wise Yield Distribution<br>{district} — {season}",
    margin=dict(l=0, r=0, t=50, b=20)
)

fig3.write_html(os.path.join(PLOT_DIR, "all_crops_pie.html"),
                include_plotlyjs="cdn", full_html=True)

# =========================================================
# 4️⃣  3D AREA vs YIELD (Fixed Hover Template)
# =========================================================
fig2 = go.Figure()

fig2.add_trace(go.Scatter3d(
    x=[0, area],
    y=[0, 0],
    z=[0, selected_pred],
    mode='lines+markers',
    marker=dict(size=6, color="red"),
    line=dict(width=4, color="red"),
    hovertemplate="<b>" + sel_crop + "</b><br>" +
                  "Area: %{x} Ha<br>" +
                  "Yield: %{z} Quintal<extra></extra>",
))

fig2.update_layout(
    title=f"3D Area vs Yield — {sel_crop}",
    scene=dict(
        xaxis_title="Area (Ha)",
        yaxis_title="(fixed)",
        zaxis_title="Yield (Quintal)"
    ),
    margin=dict(l=0, r=0, t=50, b=0)
)

fig2.write_html(os.path.join(PLOT_DIR, "selected_crop.html"),
                include_plotlyjs="cdn", full_html=True)

# =========================================================
# RETURN ONLY THE NUMBER TO PHP
# =========================================================
print(round(selected_pred, 2))
