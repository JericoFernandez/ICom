from schemas.MaterialSchema import LearningMaterialResponse, FileType
from fastapi import APIRouter, Depends, UploadFile, File, Form, Query
from schemas.ActivityLogResponse import ActivityLogResponse
from sqlalchemy.orm import Session
from fastapi import HTTPException

import crud, database.database as database
import shutil
import os

import uuid

router = APIRouter()

def get_db():
    db = database.SessionLocal()
    try:
        yield db
    finally:
        db.close()

        
UPLOAD_FOLDER = "uploads"  # local folder to save files
os.makedirs(UPLOAD_FOLDER, exist_ok=True)

#Upload Material
@router.post("/", response_model=LearningMaterialResponse)
def upload_material(
    title: str = Form(...),
    description: str = Form(None),
    file_type: FileType = Form (FileType.video),
    user_id: int = Form(...),
    file: UploadFile = File(...),
    db: Session = Depends(get_db)
):
     # Fetch user first
    user = crud.get_user_by_id(db, user_id)
    if not user:
        raise HTTPException(status_code=404, detail="User not found")
    
    # Allow only professional users to upload
    if not user.is_professional:
        raise HTTPException(status_code=403, detail="Only professional users can upload materials")
     # Unique file name
    filename = f"{uuid.uuid4().hex}_{file.filename}"
    file_location = os.path.join(UPLOAD_FOLDER, filename)

    # Save the uploaded file to disk
    with open(file_location, "wb") as buffer:
        shutil.copyfileobj(file.file, buffer)

    # Save record in DB
    material_data = {
        "title": title,
        "description": description,
        "file_type": file_type,
        "file_path": f"/uploads/{filename}"   # store filename in DB
    }

    material = crud.create_material(db, material_data, user_id)

    #Log uploads material
    crud.create_activity(
        db,
        user_id=user_id, 
        action="uploaded", 
        target_id=material.id
        )
    return material

# Get materials uploaded by a specific user
@router.get("/{user_id}/materials", response_model=list[LearningMaterialResponse])
def get_user_materials(user_id: int, db: Session = Depends(get_db)):
    materials = crud.get_materials_by_user_id(db, user_id)
    if not materials:
        raise HTTPException(status_code=404, detail="No materials found for this user.")
    return materials

# Update material safely
@router.put("/{material_id}", response_model=LearningMaterialResponse)
def update_material(
    material_id: int,
    title: str = Form(...),
    description: str = Form(None),
    file_type: FileType = Form(FileType.video),
    is_public: bool = Form(True),
    uploaded_by: int = Form(...),
    file: UploadFile = File(None),
    current_file_path: str = Form(None),  # <-- keep track of current file
    db: Session = Depends(get_db)
):
    material = crud.get_material_by_id(db, material_id)
    if not material:
        raise HTTPException(status_code=404, detail="Material not found")

    # Check if user owns the material
    if material.uploaded_by != uploaded_by:
        raise HTTPException(status_code=403, detail="Not allowed to update this material")

    # Update file if new file uploaded
    if file and file.filename:  # <-- only if new file is provided
        filename = f"{uuid.uuid4().hex}_{file.filename}"
        file_location = os.path.join(UPLOAD_FOLDER, filename)

        # Make sure folder exists
        os.makedirs(UPLOAD_FOLDER, exist_ok=True)

        # Save new file
        with open(file_location, "wb") as buffer:
            shutil.copyfileobj(file.file, buffer)

        material.file_path = f"/uploads/{filename}"
    else:
        # Keep current file if no new file
        if current_file_path:
            material.file_path = current_file_path
        # Else leave as-is (or raise error if you want)

    # Update other fields
    material.title = title
    material.description = description
    material.file_type = file_type
    material.is_public = is_public

    db.commit()
    db.refresh(material)

    # Log activity
    crud.create_activity(db, user_id=uploaded_by, action="updated", target_id=material_id)

    return material


@router.delete("/{material_id}")
def delete_material(material_id: int,
                     user_id: int = Query(...), 
                     db: Session = Depends(get_db)):
    
    material = crud.get_material_by_id(db, material_id)
    
    if not material:
        raise HTTPException(status_code=404, detail="Material not Found")
    
    crud.delete_material(db, material_id)

    #Log delete activity
    crud.create_activity(
        db,
        user_id=user_id,
        action="deleted",
        target_id=material_id
        )
    return {"message": f"Material {material_id} deleted successfully."}


#List Materials
@router.get("/", response_model=list[LearningMaterialResponse])
def list_materials(skip: int = 0, limit: int = 10, db: Session = Depends(get_db)):
    return crud.get_materials(db, skip=skip, limit=limit)

#Recent Activity
@router.get("/recent-activity", response_model=list[ActivityLogResponse])
def recent_activity(skip: int = 0, limit: int = None, db: Session = Depends(get_db)):
    return crud.get_recent_activities(db, skip=skip, limit=limit)