from pydantic import BaseModel

class MaterialClickCreate(BaseModel):
    material_id: int
    user_id: int
