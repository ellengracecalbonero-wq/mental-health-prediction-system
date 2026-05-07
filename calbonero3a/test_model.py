import pickle
import numpy as np

with open('mental_health_model.pkl', 'rb') as f:
    model = pickle.load(f)

# Test with 4 random features
test_input = np.array([[25, 1, 15, 2]])  # 4 features only
prediction = model.predict(test_input)
print(f"Test prediction with 4 features: {prediction[0]}")

# Check what values the model outputs
print(f"Model classes: {model.classes_}")