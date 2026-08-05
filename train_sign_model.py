# train_sign_model.py
import os
import cv2
import numpy as np
import joblib
from sklearn.ensemble import RandomForestClassifier
from mediapipe import solutions as mp_solutions

# --------------------------
# CONFIGURATION
# --------------------------
DATA_FOLDER = "training_images"  # folder containing subfolders 'A', 'B', 'C', ...
MODEL_PATH = "models/sign_model.kt"
MAX_HANDS = 1

mp_hands = mp_solutions.hands
hands_detector = mp_hands.Hands(static_image_mode=True, max_num_hands=MAX_HANDS, min_detection_confidence=0.5)

# --------------------------
# FUNCTIONS
# --------------------------
def extract_landmarks(image_path):
    image = cv2.imread(image_path)
    if image is None:
        return None
    image_rgb = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
    results = hands_detector.process(image_rgb)
    
    if not results.multi_hand_landmarks:
        return None
    
    # Take first hand only
    hand_landmarks = results.multi_hand_landmarks[0]
    return np.array([[lm.x, lm.y, lm.z] for lm in hand_landmarks.landmark]).flatten()

# --------------------------
# MAIN TRAINING LOOP
# --------------------------
X = []
y = []

for label in os.listdir(DATA_FOLDER):
    label_folder = os.path.join(DATA_FOLDER, label)
    if not os.path.isdir(label_folder):
        continue
    
    for img_file in os.listdir(label_folder):
        img_path = os.path.join(label_folder, img_file)
        features = extract_landmarks(img_path)
        if features is not None:
            X.append(features)
            y.append(label)
        else:
            print(f"Warning: No hand detected in {img_path}")

X = np.array(X)
y = np.array(y)

print(f"Training on {len(X)} samples...")

# Train Random Forest Classifier
clf = RandomForestClassifier(n_estimators=100)
clf.fit(X, y)

# Save model
os.makedirs(os.path.dirname(MODEL_PATH), exist_ok=True)
joblib.dump(clf, MODEL_PATH)
print(f"Model saved to {MODEL_PATH}")
