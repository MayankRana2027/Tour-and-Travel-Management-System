-- Tour and Travel Management System Database Schema (Simplified)

CREATE DATABASE IF NOT EXISTS tour_travel;
USE tour_travel;

-- Customer table
CREATE TABLE customer(
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(50) UNIQUE NOT NULL,
  phone VARCHAR(15),
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Package table
CREATE TABLE package(
  package_id INT AUTO_INCREMENT PRIMARY KEY,
  package_name VARCHAR(100) NOT NULL,
  destination VARCHAR(100) NOT NULL,
  duration INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Booking table
CREATE TABLE booking(
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  package_id INT NOT NULL,
  booking_date DATE NOT NULL,
  travel_date DATE NOT NULL,
  status VARCHAR(20) DEFAULT 'Confirmed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customer(customer_id) ON DELETE CASCADE,
  FOREIGN KEY (package_id) REFERENCES package(package_id) ON DELETE CASCADE
);

-- Admin table
CREATE TABLE admin(
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: password)
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample tour packages
INSERT INTO package (package_name, destination, duration, price, description, image) VALUES
('Golden Triangle Tour', 'Delhi, Agra, Jaipur', 7, 25000.00, 'Experience the rich cultural heritage of India with our Golden Triangle tour covering Delhi, Agra, and Jaipur. Visit iconic landmarks like the Taj Mahal, Red Fort, and Amber Palace.', 'golden_triangle.jpg'),
('Kerala Backwaters', 'Kerala', 5, 18000.00, 'Cruise through the serene backwaters of Kerala and enjoy the natural beauty of God\'s Own Country. Stay in houseboats and explore lush green landscapes.', 'kerala_backwaters.jpg'),
('Goa Beach Paradise', 'Goa', 4, 12000.00, 'Relax on pristine beaches and enjoy the vibrant nightlife of Goa. Perfect for beach lovers and party enthusiasts.', 'goa_beach.jpg'),
('Rajasthan Royal Tour', 'Rajasthan', 10, 35000.00, 'Explore the royal palaces and desert landscapes of Rajasthan. Visit Udaipur, Jodhpur, and Jaisalmer for a royal experience.', 'rajasthan_royal.jpg'),
('Himalayan Adventure', 'Manali, Shimla', 6, 22000.00, 'Adventure in the beautiful hill stations of Himachal Pradesh. Enjoy trekking, skiing, and mountain views.', 'himalayan.jpg'),
('Mumbai City Tour', 'Mumbai', 3, 8000.00, 'Explore the financial capital of India. Visit Gateway of India, Marine Drive, and Bollywood studios.', 'mumbai_city.jpg'),
('Kashmir Valley', 'Srinagar, Gulmarg', 8, 30000.00, 'Experience the paradise on earth with houseboat stays in Dal Lake and skiing in Gulmarg.', 'kashmir_valley.jpg'),
('Andaman Islands', 'Port Blair, Havelock', 7, 28000.00, 'Discover pristine beaches, coral reefs, and water sports in the Andaman Islands.', 'andaman_islands.jpg'),
('Puri Beach Holiday', 'Puri, Odisha', 4, 11000.00, 'Visit the famous Jagannath Temple and enjoy beautiful beaches. Perfect for spiritual seekers and beach lovers.', 'puri_beach.jpg'),
('Darjeeling Tea Gardens', 'Darjeeling, West Bengal', 5, 19000.00, 'Explore tea plantations, toy train rides, and stunning mountain views. Experience the charm of hill stations.', 'darjeeling_tea.jpg'),
('Varanasi Spiritual Journey', 'Varanasi, Uttar Pradesh', 4, 15000.00, 'Experience the spiritual essence of India with Ganga aarti, temple visits, and ancient ghats. A journey of enlightenment.', 'varanasi_spiritual.jpg'),
('Rishikesh Adventure Camp', 'Rishikesh, Uttarakhand', 5, 16000.00, 'White water rafting, bungee jumping, and yoga retreats. The adventure capital of India.', 'rishikesh_adventure.jpg'),
('Pondicherry French Colony', 'Pondicherry', 4, 14000.00, 'Explore the French heritage with colonial architecture, beaches, and Auroville. A unique cultural experience.', 'pondicherry_french.jpg'),
('Leh Ladakh Road Trip', 'Leh, Ladakh', 10, 40000.00, 'Journey through high-altitude deserts, pristine lakes, and Buddhist monasteries. The ultimate road trip adventure.', 'leh_ladakh.jpg'),
('Ooty Hill Station', 'Ooty, Tamil Nadu', 4, 13000.00, 'Nestled in the Nilgiri Hills, enjoy toy trains, tea gardens, and pleasant weather. Perfect for family vacations.', 'ooty_hill.jpg'),
('Khajuraho Temples', 'Khajuraho, Madhya Pradesh', 3, 12000.00, 'Marvel at the exquisite temple architecture and intricate carvings. A UNESCO World Heritage site.', 'khajuraho_temples.jpg'),
('Coorg Coffee Plantations', 'Coorg, Karnataka', 5, 17000.00, 'Stay in coffee estates, enjoy nature walks, and experience the beauty of Western Ghats.', 'coorg_coffee.jpg'),
('Udaipur City of Lakes', 'Udaipur, Rajasthan', 5, 20000.00, 'Romantic city with beautiful lakes, palaces, and heritage hotels. Perfect for honeymooners.', 'udaipur_lakes.jpg'),
('Jim Corbett Wildlife Safari', 'Jim Corbett, Uttarakhand', 4, 18000.00, 'Spot tigers and other wildlife in their natural habitat. An exciting jungle safari experience.', 'corbett_wildlife.jpg'),
('Mysore Palace Tour', 'Mysore, Karnataka', 3, 10000.00, 'Visit the majestic Mysore Palace, Chamundi Hills, and explore the royal heritage of Karnataka.', 'mysore_palace.jpg'),
('Shillong Meghalaya', 'Shillong, Meghalaya', 6, 24000.00, 'Explore the Scotland of East with waterfalls, caves, and living root bridges. Nature at its best.', 'shillong_meghalaya.jpg'),
('Ajanta Ellora Caves', 'Aurangabad, Maharashtra', 4, 15000.00, 'Discover ancient rock-cut caves with beautiful sculptures and paintings. A historical marvel.', 'ajanta_ellora.jpg'),
('Gangtok Sikkim', 'Gangtok, Sikkim', 6, 26000.00, 'Visit monasteries, enjoy mountain views, and experience the unique culture of Sikkim.', 'gangtok_sikkim.jpg'),
('Hampi Heritage Tour', 'Hampi, Karnataka', 4, 16000.00, 'Explore the ruins of the ancient Vijayanagara Empire. UNESCO World Heritage site with stunning architecture and boulder landscapes.', 'hampi_heritage.jpg'),
('Kutch Rann Festival', 'Kutch, Gujarat', 5, 22000.00, 'Experience the white desert during Rann Utsav, enjoy cultural performances, and witness the largest salt desert in India.', 'kutch_rann.jpg'),
('Kodaikanal Hill Resort', 'Kodaikanal, Tamil Nadu', 5, 15000.00, 'Princess of Hill Stations with beautiful lakes, waterfalls, and scenic viewpoints. Perfect for a peaceful retreat.', 'kodaikanal_hill.jpg'),
('Bharatpur Bird Sanctuary', 'Bharatpur, Rajasthan', 3, 12000.00, 'Keoladeo National Park - a bird watcher\'s paradise with hundreds of migratory bird species. UNESCO World Heritage site.', 'bharatpur_birds.jpg'),
('Dharamshala Spiritual Retreat', 'Dharamshala, Himachal Pradesh', 6, 21000.00, 'Home of the Dalai Lama, explore Tibetan culture, monasteries, and enjoy the peaceful mountain atmosphere.', 'dharamshala_spiritual.jpg'),
('Munnar Tea Estates', 'Munnar, Kerala', 4, 17000.00, 'Rolling tea plantations, spice gardens, and cool climate. One of Kerala\'s most beautiful hill stations.', 'munnar_tea.jpg'),
('Sanchi Stupa Tour', 'Sanchi, Madhya Pradesh', 3, 11000.00, 'Visit ancient Buddhist stupas dating back to the 3rd century BCE. A significant archaeological and religious site.', 'sanchi_stupa.jpg'),
('Jaisalmer Desert Camp', 'Jaisalmer, Rajasthan', 4, 19000.00, 'Stay in desert camps, enjoy camel safaris, and experience the golden city with its magnificent fort and havelis.', 'jaisalmer_desert.jpg'),
('Nainital Lake District', 'Nainital, Uttarakhand', 4, 14000.00, 'Beautiful lake city surrounded by mountains. Enjoy boating, cable car rides, and scenic beauty of Kumaon hills.', 'nainital_lake.jpg'),
('Konark Sun Temple', 'Konark, Odisha', 3, 10000.00, 'Marvel at the Sun Temple, a UNESCO World Heritage site with intricate stone carvings and architectural brilliance.', 'konark_sun.jpg'),
('Kanha Tiger Reserve', 'Kanha, Madhya Pradesh', 5, 23000.00, 'One of India\'s largest tiger reserves. Spot tigers, barasingha, and diverse wildlife in their natural habitat.', 'kanha_tiger.jpg'),
('Lakshadweep Islands', 'Lakshadweep', 6, 32000.00, 'Pristine coral islands with crystal clear waters, white sandy beaches, and world-class diving opportunities.', 'lakshadweep_islands.jpg'),
('Badrinath Kedarnath Yatra', 'Badrinath, Kedarnath, Uttarakhand', 8, 28000.00, 'Sacred pilgrimage to the Char Dham. Visit Badrinath and Kedarnath temples in the Himalayas.', 'badrinath_kedarnath.jpg'),
('Kanyakumari Sunrise', 'Kanyakumari, Tamil Nadu', 3, 9000.00, 'Southernmost tip of India where three seas meet. Witness spectacular sunrise and sunset views.', 'kanyakumari_sunrise.jpg'),
('Bandhavgarh Tiger Reserve', 'Bandhavgarh, Madhya Pradesh', 4, 20000.00, 'High tiger density reserve with ancient fort, diverse wildlife, and excellent safari experiences.', 'bandhavgarh_tiger.jpg'),
('Mount Abu Hill Station', 'Mount Abu, Rajasthan', 4, 13000.00, 'Only hill station in Rajasthan with Dilwara Temples, Nakki Lake, and pleasant weather year-round.', 'mount_abu.jpg'),
('Tawang Monastery', 'Tawang, Arunachal Pradesh', 7, 35000.00, 'Visit India\'s largest monastery, explore Buddhist culture, and experience the pristine beauty of the Northeast.', 'tawang_monastery.jpg'),
('Alleppey Backwaters', 'Alleppey, Kerala', 3, 11000.00, 'Houseboat stays in the serene backwaters of Alleppey. Experience authentic Kerala culture and cuisine.', 'alleppey_backwaters.jpg'),
('Chittorgarh Fort', 'Chittorgarh, Rajasthan', 3, 12000.00, 'Largest fort in India with rich history, palaces, temples, and tales of valor. A UNESCO World Heritage site.', 'chittorgarh_fort.jpg'),
('Spiti Valley Adventure', 'Spiti, Himachal Pradesh', 9, 38000.00, 'Remote high-altitude desert valley with ancient monasteries, stunning landscapes, and unique culture.', 'spiti_valley.jpg');

-- Insert sample customers (optional - for testing)
INSERT INTO customer (name, email, phone, password) VALUES
('John Doe', 'john@example.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'jane@example.com', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Mike Johnson', 'mike@example.com', '9876543212', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample bookings (optional - for testing)
INSERT INTO booking (customer_id, package_id, booking_date, travel_date, status) VALUES
(1, 1, '2024-01-15', '2024-02-01', 'Confirmed'),
(2, 3, '2024-01-20', '2024-02-15', 'Confirmed'),
(3, 5, '2024-01-25', '2024-03-01', 'Confirmed');

-- Create indexes for better performance
CREATE INDEX idx_customer_email ON customer(email);
CREATE INDEX idx_booking_customer ON booking(customer_id);
CREATE INDEX idx_booking_package ON booking(package_id);
CREATE INDEX idx_booking_date ON booking(travel_date);

-- Show table information
SELECT 'Database created successfully!' as Status;
SELECT COUNT(*) as 'Total Packages' FROM package;
SELECT COUNT(*) as 'Total Customers' FROM customer;
SELECT COUNT(*) as 'Total Bookings' FROM booking;
