"""Add is_public column to learning_materials

Revision ID: 7828c911e1ef
Revises: 61393802e8c0
Create Date: 2025-10-13 00:07:04.911712
"""
from alembic import op
import sqlalchemy as sa

# revision identifiers, used by Alembic.
revision = '7828c911e1ef'
down_revision = '61393802e8c0'
branch_labels = None
depends_on = None


def upgrade() -> None:
    """Add is_public column to learning_materials table."""
    op.add_column(
        'learning_materials',
        sa.Column('is_public', sa.Boolean(), nullable=True)
    )


def downgrade() -> None:
    """Remove is_public column from learning_materials table."""
    op.drop_column('learning_materials', 'is_public')
