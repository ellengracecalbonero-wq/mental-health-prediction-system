import pickle
import numpy as np

with open('mental_health_model.pkl', 'rb') as f:
    model = pickle.load(f)

print("=" * 50)
print("Model Information")
print("=" * 50)
print("Model type:", type(model))
print("Number of features:", model.n_features_in_)

# Try to get feature names if available
if hasattr(model, 'feature_names_in_'):
    print("Feature names:", model.feature_names_in_)
else:
    print("⚠️ No feature_names_in_ attribute")
    print("💡 The model expects 4 numerical features")

# Try to see what features were used during training
if hasattr(model, 'estimators_'):
    print("\n📊 This is a Random Forest model")
    print("📊 It expects 4 input features")

# Create a sample input to test the model
sample_input = np.array([[20, 1, 5, 3]])  # age, gender, score1, score2
try:
    prediction = model.predict(sample_input)
    print(f"\n✅ Test prediction successful!")
    print(f"Sample output (0-3 probably): {prediction[0]}")
except Exception as e:
    print(f"\n❌ Test prediction failed: {e}")

print("=" * 50)