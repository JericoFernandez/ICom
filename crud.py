from sqlalchemy.orm import Session
from models.UserModel import User
from schemas.UserSchema import UserCreate, UserUpdate
from passlib.hash import bcrypt
from models.LearningMaterialsModel import LearningMaterial
from models.ActivityLogModel import ActivityLog

#Create
def create_user(db: Session, user: UserCreate):
    hashed_password = bcrypt.hash(user.password)
    db_user = User(
        username=user.username,
        email=user.email,
        password=hashed_password,
        is_professional=user.is_professional or False
    )

    db.add(db_user)
    db.commit()
    db.refresh(db_user)
    return db_user

# Read (by id)
def get_user_by_id(db: Session, user_id: int):
    return db.query(User).filter(User.id == user_id).first()

#Read (by email)
def get_user_by_email(db: Session, email: str):
    return db.query(User).filter(User.email == email).first()

# Read (all with pagination)
def get_users(db: Session, skip: int = 0, limit: int = 10):
    return db.query(User).offset(skip).limit(limit).all()

#Update user
def update_user(db: Session, user_id: int, user_update: UserUpdate):
    db_user = db.query(User).filter(User.id == user_id).first()
    if not db_user:
        return None
    
    if user_update.username is not None:
        db_user.username = user_update.username
    if user_update.email is not None:
        db_user.email = user_update.email
    if user_update.password:
        db_user.password = bcrypt.hash(user_update.password)
    if user_update.is_professional is not None:
        db_user.is_professional = user_update.is_professional

    db.commit()
    db.refresh(db_user)
    return db_user

#Delete user
def delete_user(db: Session, user_id: int):
    db_user = db.query(User).filter(User.id == user_id).first()
    if db_user:
        db.delete(db_user)
        db.commit()
        return True
    return False

#Create Learning material 
def create_material(db: Session, material_data: dict, user_id: int):
    db_material = LearningMaterial(
        title=material_data["title"],
        description=material_data.get("description"),
        file_type=material_data["file_type"],
        file_path=material_data["file_path"],
        uploaded_by=user_id,
        is_public=material_data.get("is_public", True)
    )
    db.add(db_material)
    db.commit()
    db.refresh(db_material)
    return db_material

# Get All materials
def get_materials(db: Session, skip: int = 0, limit: int = None):
    return db.query(LearningMaterial).offset(skip).limit(limit).all()

# Get single material by id
def get_material_by_id(db: Session, material_id: int):
    return db.query(LearningMaterial).filter(LearningMaterial.id == material_id).first()

# Get materials uploaded by a specific user
def get_materials_by_user_id(db: Session, user_id: int):
    return db.query(LearningMaterial).filter(LearningMaterial.uploaded_by == user_id).all()

# Delete material by id
def delete_material(db: Session, material_id: int):
    material = db.query(LearningMaterial).filter(LearningMaterial.id == material_id).first()
    if material:
        db.delete(material)
        db.commit()
        return True
    return False

#Create Activity Log
def create_activity(db: Session, user_id: int, action: str, target_id: int, target_type: str = "material"):
    log = ActivityLog(
        user_id = user_id,
        action = action,
        target_id = target_id,
        target_type = target_type
    )

    db.add(log)
    db.commit()
    db.refresh(log)
    return log

#Get recent activities (for dashboard)
def get_recent_activities(db: Session, skip: int = 0, limit: int = None):
    return(
        db.query(ActivityLog)
        .order_by(ActivityLog.timestamp.desc())
        .offset(skip)
        .limit(limit)
        .all()
    )
