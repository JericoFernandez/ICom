from fastapi.middleware.cors import CORSMiddleware

def add_cors(app):
    origins = [
         "http://localhost:8000",  # <-- your frontend origin
        "http://127.0.0.1:8000",  # also include if you use 127.0.0.1
        "http://localhost:8001",  # optional, if you serve frontend there
        "http://127.0.0.1:8001"
    ]

    app.add_middleware(
        CORSMiddleware,
        allow_origins=origins,
        allow_credentials = True,
        allow_methods=["*"],
        allow_headers=["*"],
    )