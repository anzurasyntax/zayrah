import pandas as pd
from sqlalchemy import create_engine
import os, json
from dotenv import load_dotenv

# Load Laravel .env
load_dotenv()

DB_USER = os.getenv("DB_USERNAME")
DB_PASS = os.getenv("DB_PASSWORD")
DB_NAME = os.getenv("DB_DATABASE")
DB_HOST = os.getenv("DB_HOST", "127.0.0.1")

# Connect
engine = create_engine(f"mysql+pymysql://{DB_USER}:{DB_PASS}@{DB_HOST}/{DB_NAME}")

# Query
df = pd.read_sql("SELECT * FROM user_activity_logs", engine)

# Example analytics: Page views
page_views = df['page'].value_counts().to_dict()

# Print JSON (Laravel will capture this)
print(json.dumps({"page_views": page_views}))
