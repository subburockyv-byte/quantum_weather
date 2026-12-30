# quantum_weather
Quantum Weather & Climate Forecasting

A web application that predicts Rain / No Rain and compares classical machine learning models with a Quantum Support Vector Classifier (QSVC).

B.E. Computer Science mini project, Proudhadevaraya Institute of Technology, Hosapete (affiliated to VTU).

Problem

Weather data has many related, non-linear features. This project tests how a quantum kernel method performs on rainfall classification compared with classical models.

Features
Enter a city name and view weather information
Rain / No Rain prediction
Classical and quantum model comparison (accuracy and computation time)
Temperature and humidity charts
Models
Classical: Linear Regression, Decision Tree, Random Forest, SVC
Quantum: QSVC, built with Qiskit
Architecture

System architecture

Tech stack

Python 3, Flask, pandas, NumPy, scikit-learn, Qiskit, HTML, CSS, JavaScript

Data

Multi-city daily weather data. Features selected: temperature, humidity, rain and wind speed. Preprocessing cleans missing values, converts date formats and normalises features.

Setup

Download or clone this repository, open a terminal in its folder, then run:

bash
python -m venv venv
source venv/bin/activate        # Windows: venv\Scripts\activate
pip install -r requirements.txt
python app.py

An IBM Quantum API key is required. Open the address shown in the terminal.

Results
<img width="2570" height="710" alt="image" src="https://github.com/user-attachments/assets/366eef68-48fe-4819-8e18-4019b090c990" />

<img width="551" height="480" alt="image" src="https://github.com/user-attachments/assets/a0157530-a0ca-43f8-b79b-a5ba57aa3fbb" />

Sample run for Delhi:

Measure	Classical	QSVC
<img width="1130" height="496" alt="image" src="https://github.com/user-attachments/assets/d7ce14e4-bd5f-459f-b81c-8c5eb9a71636" />

Accuracy	68.24%	71.28%
Computation time	1.58 s	1.03 s

In this test QSVC scored about 3 percentage points higher. This is one city and does not prove a general quantum advantage.

Screenshots
<img width="711" height="528" alt="image" src="https://github.com/user-attachments/assets/7da69fe9-95f8-49ba-b5d6-f4887cc39df4" />


Quantum comparison and circuit diagram
<img width="416" height="238" alt="image" src="https://github.com/user-attachments/assets/f539ef94-c249-40ae-a801-0cfd8c4bf5f9" />

<img width="1217" height="615" alt="image" src="https://github.com/user-attachments/assets/ebc3734c-ab78-45d0-8e38-e7295f822a1f" />



Limitations
Predicts only Rain / No Rain
Results reported here cover one city
Further testing is needed on larger datasets and across several cities and seasons
Future work
Multi-day forecasting and rainfall amount prediction
Larger datasets and real quantum hardware
Cloud or mobile deployment
Team
P Subbalaxmi
S Geethanjali
Sabiya Banu
R Shwetha

Guide: Dr. Aruna Kumara B

References
Nielsen & Chuang, Quantum Computation and Quantum Information, 2010
Pedregosa et al., "Scikit-learn: Machine Learning in Python", JMLR, 2011
Abraham et al., "Qiskit: An Open-Source Framework for Quantum Computing", 2019
