-- KrishiDisha database schema
CREATE DATABASE IF NOT EXISTS krishidisha CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE krishidisha;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;
CREATE TABLE crops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    scientific_name VARCHAR(200) DEFAULT NULL,
    origin VARCHAR(150) DEFAULT NULL,
    availability VARCHAR(100) DEFAULT NULL,
    history TEXT DEFAULT NULL,
    variety TEXT DEFAULT NULL,
    global_demand TEXT DEFAULT NULL,
    export_import VARCHAR(100) DEFAULT NULL,
    region VARCHAR(100) DEFAULT NULL,
    soil VARCHAR(100) DEFAULT NULL,
    season VARCHAR(100) DEFAULT NULL,
    vitamin VARCHAR(100) DEFAULT NULL,
    recipe TEXT DEFAULT NULL,
    profitability VARCHAR(100) DEFAULT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;
CREATE TABLE diseases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crop_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    symptoms TEXT NOT NULL,
    solution TEXT NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE CASCADE
) ENGINE = InnoDB;
CREATE TABLE consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    reply TEXT DEFAULT NULL,
    status ENUM('pending', 'answered') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE = InnoDB;
CREATE TABLE crop_countries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crop_id INT NOT NULL,
    country VARCHAR(150) NOT NULL,
    availability VARCHAR(100) DEFAULT NULL,
    demand TEXT DEFAULT NULL,
    profitability VARCHAR(100) DEFAULT NULL,
    FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE CASCADE
) ENGINE = InnoDB;
INSERT INTO users (name, email, password, role)
VALUES (
        'Admin User',
        'admin@example.com',
        '$2y$10$QmUgvxceRbS5B9h9vyqTn.bIWnQgjkQUnhof0cG0xJYTCN3Zq3k8S',
        'admin'
    ),
    (
        'Demo User',
        'user@example.com',
        '$2y$10$OKv.d3Of4Bh6dnRVaVij5.Km5xqXGqSaYt8IBraM8H192jY7e4NoS',
        'user'
    );
INSERT INTO crops (
        name,
        scientific_name,
        origin,
        availability,
        history,
        variety,
        global_demand,
        export_import,
        region,
        soil,
        season,
        vitamin,
        recipe,
        profitability,
        image_url
    )
VALUES (
        'Rice',
        'Oryza sativa',
        'Asia',
        'Available in Bangladesh',
        'Rice is the staple crop in Bangladesh and is cultivated in wetland areas.',
        'Boro, Aman, Aus',
        'High domestic demand and stable export potential',
        'Exports rice rice products',
        'All Bangladesh',
        'Clayey loam',
        'Monsoon / Winter',
        'B1, B2, B3',
        'Cook rice with minimal water and steam vegetables separately to retain nutrients.',
        'Good',
        'https://images.unsplash.com/photo-1506806732259-39c2d0268443'
    ),
    (
        'Tomato',
        'Solanum lycopersicum',
        'South America',
        'Seasonal availability',
        'Tomato has been grown for both local consumption and export.',
        'Hybrid, Local',
        'High demand in local markets and processing industries',
        'Mostly imported seeds, locally grown produce',
        'All Bangladesh',
        'Sandy loam',
        'Winter',
        'Vitamin C, Vitamin K',
        'Use fresh tomatoes in salads and cook quickly to preserve Vitamin C.',
        'Medium',
        'https://images.unsplash.com/photo-1582515073490-39981350b77a'
    ),
    (
        'Spinach',
        'Spinacia oleracea',
        'Central Asia',
        'Available in Bangladesh',
        'Spinach is a leafy vegetable rich in nutrients and easy to grow in home gardens.',
        'Local, Hybrid',
        'Strong demand among nutrition-conscious consumers',
        'Imported in some off-seasons',
        'All Bangladesh',
        'Loamy soil',
        'Winter / Spring',
        'Vitamin A, Vitamin C, Iron',
        'Steam spinach briefly and season after cooking to preserve vitamins.',
        'High',
        'https://images.unsplash.com/photo-1506806732259-39c2d0268443'
    );
INSERT INTO diseases (crop_id, name, symptoms, solution, image_url)
VALUES (
        1,
        'Rice Blast',
        'Spots on leaves, neck rot, poor grain filling.',
        'Apply resistant varieties, maintain proper spacing, and use balanced fertilizer.',
        ''
    ),
    (
        2,
        'Tomato Wilt',
        'Yellowing leaves, wilting, stem browning.',
        'Remove infected plants, rotate crops, and use safe fungicides.',
        ''
    ),
    (
        3,
        'Downy Mildew',
        'Leaf yellowing and fuzzy spores on undersides.',
        'Ensure good air circulation and avoid waterlogging.',
        ''
    );
INSERT INTO crop_countries (
        crop_id,
        country,
        availability,
        demand,
        profitability
    )
VALUES (
        1,
        'India',
        'High',
        'Strong demand for rice varieties',
        'Good export returns'
    ),
    (
        1,
        'Bangladesh',
        'High',
        'Critical staple demand',
        'Stable profitability'
    ),
    (
        2,
        'Bangladesh',
        'Seasonal',
        'Strong market demand',
        'Moderate profit'
    ),
    (
        3,
        'Bangladesh',
        'High',
        'Growing nutritional demand',
        'High profit'
    );