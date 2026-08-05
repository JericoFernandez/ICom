from fastapi import APIRouter, Depends, HTTPException, UploadFile, File
from sqlalchemy.orm import Session
from cloudinary_config import cloudinary
import cloudinary.uploader 
import crud, database.database as database
from models.UserModel import User

from schemas.UserSchema import UserResponse, UserCreate, UserUpdate
from routers.login import get_current_user

router = APIRouter()

# Dependency for DB session
def get_db():
    db = database.SessionLocal()
    try:
        yield db
    finally:
        db.close()


#Create new user
@router.post("/", response_model=UserResponse)
def create_user(user: UserCreate, db: Session = Depends(get_db)):

    # Check if email already eexist
    db_user = crud.get_user_by_email(db, email=user.email)
    if db_user:
        raise HTTPException(status_code=400, detail="Email already registered")
    
    #Create user in db
    return crud.create_user(db=db, user=user)


#Create single user by id
@router.get("/{user_id}", response_model=UserResponse)
def read_user(user_id: int, db: Session = Depends(get_db)):
    db_user = crud.get_user_by_id(db, user_id=user_id)
    if not db_user:
        raise HTTPException(status_code=404, detail="User not found")
    return db_user


#Get all users
@router.get("/", response_model=list[UserResponse])
def read_users(skip: int = 0, limit: int = None, db: Session = Depends(get_db)):
    return crud.get_users(db, skip=skip, limit=limit)


#Update all user by id
@router.put("/{user_id}", response_model=UserResponse)
def update_user(user_id: int, user: UserUpdate, db: Session = Depends(get_db)):
    updated_user = crud.update_user(db, user_id, user)
    if not updated_user:
        raise HTTPException(status_code=404, detail="User not found")
    return updated_user

#Delete by id 
@router.delete("/{user_id}")
def delete_user(user_id: int, db: Session = Depends(get_db)):
    success = crud.delete_user(db, user_id)
    if not success:
        raise HTTPException(status_code=404, detail="User not found")
    return {"detail": "User deleted"}

#PROFILE UPLOAD (CLOUDINARY)
@router.post("/upload-profile")
async def upload_profile_image(
    file: UploadFile = File(...),
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    # Find user
    user = db.query(User).filter(User.id == current_user.id).first()
    if not user:
        raise HTTPException(status_code=404, detail="User not found")

    # Upload to Cloudinary
    try:
        result = cloudinary.uploader.upload(
            file.file,
            folder="profile_pictures",
            resource_type="image"
        )

        # Save URL in DB
        user.profile_image = result["secure_url"]
        db.commit()
        db.refresh(user)

        return {"id": user.id, "profile_image": user.profile_image}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))