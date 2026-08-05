import cv2
import os

LETTER = "Na"  # the sign letter you're capturing
OUTPUT_DIR = f"training_images/{LETTER}"
os.makedirs(OUTPUT_DIR, exist_ok=True)

#Unli pic
cap = cv2.VideoCapture(0)
count = 0

print("Press SPACE to capture, ESC to exit")

while True:
    ret, frame = cap.read()
    if not ret:
        break
 # Flip horizontally so it's not mirrored
    frame = cv2.flip(frame, 1)

    cv2.imshow("Capture", frame)
    key = cv2.waitKey(1)

    if key == 27:  # ESC
        break
    elif key == 32:  # SPACE
        filename = os.path.join(OUTPUT_DIR, f"{count}.jpg")
        cv2.imwrite(filename, frame)
        print(f"Saved {filename}")
        count += 1

cap.release()
cv2.destroyAllWindows()
