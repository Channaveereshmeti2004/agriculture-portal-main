import pandas as pd
import sys
import os
import plotly.graph_objects as go
from plotly.subplots import make_subplots

# Load dataset
df = pd.read_csv('ML/rainfall_prediction/rainfall_in_india_1901-2015.csv')

valid_months = [
    "JAN","FEB","MAR","APR","MAY","JUN",
    "JUL","AUG","SEP","OCT","NOV","DEC"
]

# Predict rainfall
def predict_rainfall(region, month):

    if region not in df['SUBDIVISION'].values:
        return {"error": f"Region '{region}' not found."}

    month = month.upper()
    if month not in valid_months:
        return {"error": f"Invalid month '{month}'. Use: {', '.join(valid_months)}"}

    region_data = df[df['SUBDIVISION'] == region]
    avg_rainfall = region_data[month].mean()

    generate_rainfall_graph(region)

    return {
        "predicted_rainfall": round(avg_rainfall, 2),
        "month": month,
        "region": region
    }


# ============================================
#   COMBINED: 3D Scatter + 3D Bar (Glow Effect)
# ============================================
def generate_rainfall_graph(region):
    region_data = df[df['SUBDIVISION'] == region]
    monthly_means = region_data[valid_months].mean().values

    fig = make_subplots(
        rows=1, cols=2,
        specs=[[{"type": "scene"}, {"type": "scene"}]],
        subplot_titles=("3D Scatter Rainfall Graph", "3D Glow Bar Height Map")
    )

    # -------------------------------
    # 1) OLD GRAPH — 3D Scatter + Line
    # -------------------------------
    fig.add_trace(
        go.Scatter3d(
            x=valid_months,
            y=[region] * len(valid_months),
            z=monthly_means,
            mode='markers+lines',
            marker=dict(size=7, color=monthly_means, colorscale="Viridis"),
            line=dict(color="lightblue", width=3),
            name="Scatter3D"
        ),
        row=1, col=1
    )

    # --------------------------------------
    # 2) NEW GRAPH — 3D Glow Bars (with glow)
    # --------------------------------------

    # Outer glow and inner bar colors
    outer_glow_colors = [
        'rgba(255,0,0,0.9)', 'rgba(255,128,0,0.9)', 'rgba(255,255,0,0.9)',
        'rgba(0,255,0,0.9)', 'rgba(0,128,255,0.9)', 'rgba(128,0,255,0.9)',
        'rgba(0,255,255,0.9)', 'rgba(255,0,255,0.9)', 'rgba(0,255,128,0.9)',
        'rgba(255,0,128,0.9)', 'rgba(255,215,0,0.9)', 'rgba(165,42,42,0.9)'
    ]

    inner_bar_colors = [
        'rgba(255,0,0,0.5)', 'rgba(255,128,0,0.5)', 'rgba(255,255,0,0.5)',
        'rgba(0,255,0,0.5)', 'rgba(0,128,255,0.5)', 'rgba(128,0,255,0.5)',
        'rgba(0,255,255,0.5)', 'rgba(255,0,255,0.5)', 'rgba(0,255,128,0.5)',
        'rgba(255,0,128,0.5)', 'rgba(255,215,0,0.5)', 'rgba(165,42,42,0.5)'
    ]

    for i, val in enumerate(monthly_means):

        # OUTER GLOW (bigger + transparent)
        fig.add_trace(
            go.Mesh3d(
                x=[i-0.1, i+0.9, i+0.9, i-0.1],
                y=[-0.1, -0.1, 0.9, 0.9],
                z=[0, 0, val+0.3, val+0.3],
                color=outer_glow_colors[i],
                opacity=0.35,
                name=f"{valid_months[i]} Glow",
                showscale=False
            ),
            row=1, col=2
        )

        # INNER BAR (solid bar)
        fig.add_trace(
            go.Mesh3d(
                x=[i, i+0.8, i+0.8, i],
                y=[0, 0, 0.8, 0.8],
                z=[0, 0, val, val],
                color=inner_bar_colors[i],
                opacity=0.95,
                name=f"{valid_months[i]} Bar",
                showscale=False
            ),
            row=1, col=2
        )

    # Layout settings
    fig.update_layout(
        title=f"Interactive 3D Rainfall Visualizations - {region}",
        height=700,
        scene=dict(
            xaxis_title="Month",
            yaxis_title="Region",
            zaxis_title="Rainfall (mm)"
        ),
        scene2=dict(
            xaxis=dict(
                tickvals=list(range(len(valid_months))),
                ticktext=valid_months
            ),
            yaxis_title="",
            zaxis_title="Rainfall (mm)"
        )
    )

    # Save HTML file
    save_path = "E:/xampp/htdocs/agriculture-portal-main/farmer/ML/rainfall_prediction/rainfall_graph.html"
    fig.write_html(save_path)


# CGI Inputs
region_input = sys.argv[1]
month_input = sys.argv[2]

result = predict_rainfall(region_input, month_input)

print("Content-type: text/html\n")

if "error" in result:
    print(f"<h3>Error: {result['error']}</h3>")
else:
    print(f"<h2>Rainfall Prediction</h2>")
    print(f"<p><b>Region:</b> {result['region']}</p>")
    print(f"<p><b>Month:</b> {result['month']}</p>")
    print(f"<p><b>Predicted Rainfall:</b> {result['predicted_rainfall']} mm</p>")

    print("<iframe src='/agriculture-portal-main/farmer/ML/rainfall_prediction/rainfall_graph.html' width='100%' height='700px' style='border:none;'></iframe>")
