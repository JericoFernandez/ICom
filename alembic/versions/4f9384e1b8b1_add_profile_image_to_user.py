"""add profile_image to user

Revision ID: 4f9384e1b8b1
Revises: 5c3325df4a5f
Create Date: 2025-09-22 11:05:08.131955

"""
from typing import Sequence, Union

from alembic import op
import sqlalchemy as sa


# revision identifiers, used by Alembic.
revision: str = '4f9384e1b8b1'
down_revision: Union[str, Sequence[str], None] = '5c3325df4a5f'
branch_labels: Union[str, Sequence[str], None] = None
depends_on: Union[str, Sequence[str], None] = None


def upgrade() -> None:
    op.add_column('users', sa.Column('profile_image', sa.String(255), nullable=True))

def downgrade() -> None:
    op.drop_column('users', 'profile_image')


