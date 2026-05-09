## KrishiDisha REST API Documentation

### Base URL
```
http://localhost/krishidisha/api/
```

---

## 1. CROPS API

### Get All Crops (Search)
```
GET /crops.php?action=list&region=All%20Bangladesh&soil=Clayey%20loam&season=Winter
```
**Response:**
```json
{
  "status": 200,
  "message": "Crops retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "Rice",
      "scientific_name": "Oryza sativa",
      "region": "All Bangladesh",
      "soil": "Clayey loam",
      "season": "Winter"
    }
  ]
}
```

### Get Single Crop
```
GET /crops.php?action=get&id=1
```

### Get Regions
```
GET /crops.php?action=regions
```

### Get Soils
```
GET /crops.php?action=soils
```

### Get Seasons
```
GET /crops.php?action=seasons
```

### Get Vitamins
```
GET /crops.php?action=vitamins
```

### Create Crop (POST)
```
POST /crops.php?action=create
Content-Type: application/json

{
  "name": "Wheat",
  "scientific_name": "Triticum aestivum",
  "origin": "Middle East",
  "availability": "Available",
  "region": "Northern Bangladesh",
  "soil": "Sandy loam",
  "season": "Winter",
  "vitamin": "B1, B3",
  "profitability": "Good",
  "image_url": "https://..."
}
```

### Update Crop (PUT)
```
PUT /crops.php?action=update&id=1
Content-Type: application/json

{
  "name": "Updated Crop Name",
  "season": "All Year"
}
```

### Delete Crop
```
DELETE /crops.php?action=delete&id=1
```

---

## 2. DISEASES API

### Get Diseases by Crop
```
GET /diseases.php?action=list&crop_id=1
```

### Get All Diseases
```
GET /diseases.php?action=all
```

### Get Single Disease
```
GET /diseases.php?action=get&id=1
```

### Create Disease (POST)
```
POST /diseases.php?action=create
Content-Type: application/json

{
  "crop_id": 1,
  "name": "Leaf Spot",
  "symptoms": "Brown spots on leaves",
  "solution": "Apply fungicide",
  "image_url": "https://..."
}
```

### Update Disease (PUT)
```
PUT /diseases.php?action=update&id=1
Content-Type: application/json

{
  "name": "Updated Disease Name",
  "solution": "New solution"
}
```

### Delete Disease
```
DELETE /diseases.php?action=delete&id=1
```

---

## 3. USERS API

### Register
```
POST /users.php?action=register
Content-Type: application/json

{
  "name": "John Farmer",
  "email": "john@example.com",
  "password": "password123"
}
```

### Login
```
POST /users.php?action=login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "admin123"
}
```

**Response:**
```json
{
  "status": 200,
  "message": "Login successful",
  "data": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com",
    "role": "admin"
  }
}
```

---

## 4. CONSULTATIONS API

### Get User Consultations
```
GET /consultations.php?action=list&user_id=1
```

### Get All Consultations
```
GET /consultations.php?action=all
```

### Get Single Consultation
```
GET /consultations.php?action=get&id=1
```

### Create Consultation (POST)
```
POST /consultations.php?action=create
Content-Type: application/json

{
  "user_id": 1,
  "subject": "Rice cultivation problem",
  "message": "How to prevent rice blast disease?"
}
```

### Reply to Consultation (POST)
```
POST /consultations.php?action=reply
Content-Type: application/json

{
  "consultation_id": 1,
  "reply": "Apply resistant varieties and maintain proper spacing."
}
```

### Delete Consultation
```
DELETE /consultations.php?action=delete&id=1
```

---

## Example cURL Requests

### Search Crops
```bash
curl "http://localhost/krishidisha/api/crops.php?action=list&region=All%20Bangladesh"
```

### Login
```bash
curl -X POST "http://localhost/krishidisha/api/users.php?action=login" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"admin123"}'
```

### Create Crop
```bash
curl -X POST "http://localhost/krishidisha/api/crops.php?action=create" \
  -H "Content-Type: application/json" \
  -d '{"name":"Onion","region":"All Bangladesh","soil":"Sandy loam"}'
```

---

## Error Responses

```json
{
  "status": 400,
  "message": "Invalid action",
  "data": null
}
```

**Common Status Codes:**
- 200: Success
- 201: Created
- 400: Bad Request
- 401: Unauthorized
- 404: Not Found
- 405: Method Not Allowed
- 409: Conflict
- 500: Server Error
