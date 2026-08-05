import mediapipe as mp
import numpy as np
from PIL import Image
import io

mp_hands = mp.solutions.hands

class MediaPipeService:
    def __init__(self):
        self.hands = mp_hands.Hands(
            static_image_mode=True,
            max_num_hands=2,
            min_detection_confidence=0.5
        )

    def process_image(self, file_bytes: bytes):
        # Convert bytes → numpy → RGB
        image = Image.open(io.BytesIO(file_bytes)).convert("RGB")
        np_img = np.array(image)

        results = self.hands.process(np_img)

        landmarks = []
        if results.multi_hand_landmarks:
            for hand in results.multi_hand_landmarks:
                coords = [(lm.x, lm.y, lm.z) for lm in hand.landmark]
                landmarks.append(coords)

        return landmarks
