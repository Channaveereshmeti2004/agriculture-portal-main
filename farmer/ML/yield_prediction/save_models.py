# save_models.py
import pandas as pd
import numpy as np
import pickle
import warnings
warnings.filterwarnings("ignore")

from sklearn.model_selection import train_test_split
from sklearn.preprocessing import OneHotEncoder
from sklearn.ensemble import RandomForestRegressor
from xgboost import XGBRegressor
from lightgbm import LGBMRegressor
from catboost import CatBoostRegressor
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score

# ---------------- CONFIG ----------------
CSV_PATH = "farmer/ML/yield_prediction/karnataka_official_crop_production_1997_2023.csv"
BASE = "farmer/ML/yield_prediction/"
RANDOM_STATE = 42
# -----------------------------------------

print("Loading CSV:", CSV_PATH)
df = pd.read_csv(CSV_PATH)

# ---------------- CLEANING ----------------
# Required columns
required = ["State", "District", "Season", "Crop", "Area_Ha", "Production_Quintal"]

missing = [c for c in required if c not in df.columns]
if missing:
    print("❌ Missing columns in CSV:", missing)
    raise SystemExit

# Remove NaN / zero
df = df.dropna(subset=["Area_Ha", "Production_Quintal"])
df = df[df["Area_Ha"] > 0]

# Production is ALREADY in quintals (from govt data)
df["prod_quintal"] = df["Production_Quintal"]

# Yield in quintal per hectare
df["yield_q_per_ha"] = df["prod_quintal"] / df["Area_Ha"]

# Convert to quintal per acre
df["yield_q_per_acre"] = df["yield_q_per_ha"] / 2.47105381

# Remove unrealistic values
df = df[(df["yield_q_per_acre"] >= 1) & (df["yield_q_per_acre"] <= 300)]

# Clip extreme outliers
low, high = df["yield_q_per_acre"].quantile([0.01, 0.99])
df["yield_q_per_acre"] = df["yield_q_per_acre"].clip(low, high)

print("Training rows after cleaning:", len(df))

# ---------------- MODEL TRAINING ----------------
categorical_cols = ["State", "District", "Season", "Crop"]
X = df[categorical_cols + ["Area_Ha"]]
y = df["yield_q_per_acre"].values

X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=RANDOM_STATE
)

ohe = OneHotEncoder(handle_unknown="ignore", sparse_output=False)
ohe.fit(X_train[categorical_cols])

X_train_cat = ohe.transform(X_train[categorical_cols])
X_train_final = np.hstack((X_train_cat, X_train[["Area_Ha"]].values))

print("Training RandomForest...")
rf = RandomForestRegressor(n_estimators=300, random_state=RANDOM_STATE)
rf.fit(X_train_final, y_train)

print("Training XGBoost...")
xgb = XGBRegressor(
    n_estimators=400, learning_rate=0.05, max_depth=7,
    subsample=0.9, colsample_bytree=0.9, random_state=RANDOM_STATE,
    objective="reg:squarederror"
)
xgb.fit(X_train_final, y_train)

print("Training LightGBM...")
lgb = LGBMRegressor(
    n_estimators=600, learning_rate=0.05, random_state=RANDOM_STATE
)
lgb.fit(X_train_final, y_train)

print("Training CatBoost...")
cat = CatBoostRegressor(
    iterations=500, learning_rate=0.05, depth=6,
    verbose=False, random_seed=RANDOM_STATE
)
cat.fit(X_train_final, y_train)

# --------------- SAVE MODELS ---------------
print("Saving models to:", BASE)

pickle.dump(ohe, open(BASE + "encoder.pkl", "wb"))
pickle.dump(rf, open(BASE + "model_rf.pkl", "wb"))
pickle.dump(xgb, open(BASE + "model_xgb.pkl", "wb"))
pickle.dump(lgb, open(BASE + "model_lgb.pkl", "wb"))
pickle.dump(cat, open(BASE + "model_cat.pkl", "wb"))

# --------------- VALIDATION ---------------
X_test_cat = ohe.transform(X_test[categorical_cols])
X_test_final = np.hstack((X_test_cat, X_test[["Area_Ha"]].values))

preds = (
    rf.predict(X_test_final)*0.15 +
    xgb.predict(X_test_final)*0.35 +
    lgb.predict(X_test_final)*0.25 +
    cat.predict(X_test_final)*0.25
)

mae = mean_absolute_error(y_test, preds)
rmse = mean_squared_error(y_test, preds)**0.5
r2 = r2_score(y_test, preds)

print("\n=== MODEL VALIDATION ===")
print(f"MAE : {mae:.3f} quintal/acre")
print(f"RMSE: {rmse:.3f}")
print(f"R2  : {r2:.3f}")
print("=========================")

print("All models saved successfully!")
