import pickle
import numpy as np

with open('mental_health_model.pkl', 'rb') as f:
    model = pickle.load(f)

print("=" * 50)
print("Model Direct Test")
print("=" * 50)

test_cases = [
    [20, 0, 5, 1],
    [25, 1, 10, 2],
    [30, 0, 15, 3],
    [35, 1, 20, 4],
    [40, 0, 25, 5],
]

for i, test in enumerate(test_cases):
    features = np.array(test).reshape(1, -1)
    prediction = model.predict(features)
    print(f"Test {i+1}: {test} -> Prediction: {prediction[0]}")

print("\n" + "=" * 50)
print("Model classes (possible outputs):", model.classes_)
print("=" * 50)