import pandas as pd
import numpy as np
import matplotlib
matplotlib.use('Agg')   # important for CGI
import matplotlib.pyplot as plt
import joblib
from collections import Counter
import cgitb
cgitb.enable()
import sys
import os

header = ['State_Name', 'District_Name', 'Season', 'Crop'] 

class Question:
    def __init__(self,column,value):
        self.column =column
        self.value=value
    def match(self,example):
        val = example[self.column]
        return val == self.value
    def match2(self,example):
        if example == 'True' or example == 'true' or example == '1':
            return True
        else:
            return False
    def __repr__(self):
        return "Is %s %s %s?" %(
            header[self.column],"==",str(self.value))
            
            
def class_counts(Data):
    counts= {}
    for row in Data:
        label =row[-1]
        if label not in counts:
             counts[label] = 0
        counts[label] += 1
    return counts


class Leaf:
    def __init__(self,Data):
        self.predictions = class_counts(Data)


class Decision_Node:
    def __init__(self,question,true_branch,false_branch):
        self.question=question
        self.true_branch = true_branch
        self.false_branch = false_branch


def print_leaf(counts):
    total = sum(counts.values())*1.0
    probs = {}
    for lbl in counts.keys():
        probs[lbl] =str(int(counts[lbl]/total * 100)) + "%"
    return probs

def classify(row,node):
    if isinstance(node,Leaf):
        return node.predictions
    if node.question.match(row):
        return classify(row,node.true_branch)
    else:
        return classify(row,node.false_branch)


# Load model
dt_model_final= joblib.load('ML/crop_prediction/filetest2.pkl') 


# Get inputs from CGI
state = sys.argv[1]
district = sys.argv[2]
season = sys.argv[3]

testing_data = [[state, district, season]]

for row in testing_data:
    Predict_dict = (print_leaf(classify(row, dt_model_final))).copy()

# Convert prediction keys to crop list
crop_list = list(Predict_dict.keys())


# ==========================
#   CREATE MULTI-GRAPH IMAGE
# ==========================
fig, axes = plt.subplots(1, 3, figsize=(18, 6))

# --- 1. BAR CHART ---
axes[0].barh(crop_list, [1] * len(crop_list))
axes[0].set_title("Recommended Crops (Bar)")

# --- 2. PIE CHART ---
axes[1].pie([1]*len(crop_list), labels=crop_list, autopct="%1.0f%%")
axes[1].set_title("Crop Distribution (Pie)")

# --- 3. LINE CHART ---
axes[2].plot(range(len(crop_list)), [1]*len(crop_list), marker='o')
axes[2].set_xticks(range(len(crop_list)))
axes[2].set_xticklabels(crop_list, rotation=45, ha='right')
axes[2].set_title("Crop Trend (Line)")

plt.tight_layout()

# SAVE IMAGE
chart_path = "E:/xampp/htdocs/agriculture-portal-main/farmer/ML/crop_prediction/crop_chart.png"
plt.savefig(chart_path)
plt.close()


# ==========================
#     CGI OUTPUT
# ==========================
print("Content-type: text/html\n")
print("<h2>Result</h2>")

print("<p style='font-size:18px;'>Crops suitable for your region:</p>")
print("<ul>")
for key in crop_list:
    print(f"<li>{key}</li>")
print("</ul>")

# Display chart (NO frontend change required)
print("<img src='/agriculture-portal-main/farmer/ML/crop_prediction/crop_chart.png' width='100%' style='margin-top:20px;'>")
