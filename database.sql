-- SQL export for MARANGA BARBERSHOP
CREATE DATABASE IF NOT EXISTS maranga_barbershop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE maranga_barbershop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    position VARCHAR(100) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE barbers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    title VARCHAR(120) NOT NULL,
    experience VARCHAR(60) NOT NULL,
    photo VARCHAR(255) NOT NULL,
    available TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE hairstyles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    price DECIMAL(9,2) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(9,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    barber_id INT NOT NULL,
    hairstyle_id INT NOT NULL,
    service_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    payment_method VARCHAR(80) NOT NULL,
    payment_status VARCHAR(80) NOT NULL DEFAULT 'Pending',
    status VARCHAR(80) NOT NULL DEFAULT 'Confirmed',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE CASCADE,
    FOREIGN KEY (hairstyle_id) REFERENCES hairstyles(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    amount DECIMAL(9,2) NOT NULL,
    method VARCHAR(80) NOT NULL,
    status VARCHAR(80) NOT NULL,
    payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    rating TINYINT NOT NULL DEFAULT 5,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (first_name, last_name, email, phone, password, role) VALUES
('Admin', 'Maranga', 'admin@marangabarbershop.co.ke', '+254700000001', '$2y$10$84Q9m1.0UJkbiZtUvGNjzOpNpfTESlNEEU5IB7L07zvKX6qknLloe', 'admin'),
('Alex', 'Kariuki', 'alex@example.com', '+254700000002', '$2y$10$2x7V/9Xcio5LVODfZjWzRuyqpFtbizrfjMmMKVbv.aCtf3NHgMRUW', 'customer');

INSERT INTO admins (user_id, position) VALUES
(1, 'Head Administrator');

INSERT INTO barbers (name, title, experience, photo) VALUES
('Kevin Njenga', 'Master Barber', '8', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=800&q=80'),
('Fatima Odhiambo', 'Braids Specialist', '6', 'https://images.unsplash.com/photo-1531891437562-5dc0f2530545?auto=format&fit=crop&w=800&q=80'),
('Mark Otieno', 'Fade Artist', '5', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800&q=80'),
('Sarah Wanjiku', 'Style Consultant', '7', 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=800&q=80');

INSERT INTO hairstyles (name, category, price, description, image) VALUES
('Classic Taper Fade', 'Fade cuts', 900.00, 'Clean taper fade with sharp edges and precision blending.', 'https://images.pexels.com/photos/12074386/pexels-photo-12074386.jpeg?cs=srgb&dl=pexels-ali-aliev-415042-12074386.jpg&fm=jpg'),
('Skin Fade', 'Fade cuts', 950.00, 'Sharp skin fade with a polished finish and precise blending.', 'https://images.pexels.com/photos/7447132/pexels-photo-7447132.jpeg?cs=srgb&dl=pexels-gustavo-fring-7447132.jpg&fm=jpg'),
('Low Fade', 'Fade cuts', 850.00, 'A versatile low fade that works great with beards or clean looks.', 'https://images.pexels.com/photos/7447146/pexels-photo-7447146.jpeg?cs=srgb&dl=pexels-gustavo-fring-7447146.jpg&fm=jpg'),
('Burst Fade', 'Fade cuts', 980.00, 'Modern burst fade around the ears for a smart, trendy finish.', 'https://images.pexels.com/photos/7447151/pexels-photo-7447151.jpeg?cs=srgb&dl=pexels-gustavo-fring-7447151.jpg&fm=jpg'),
('Short Dreadlocks', 'Dreadlocks', 1300.00, 'Low-maintenance short dreadlocks with natural texture.', 'https://images.pexels.com/photos/18790491/pexels-photo-18790491.jpeg?cs=srgb&dl=pexels-eons-18790491.jpg&fm=jpg'),
('Shoulder-Length Dreads', 'Dreadlocks', 1500.00, 'Shoulder-length dreadlocks styled with clean edges.', 'https://images.pexels.com/photos/33499507/pexels-photo-33499507.jpeg?cs=srgb&dl=pexels-akoonie-33499507.jpg&fm=jpg'),
('Curly Dreadlocks', 'Dreadlocks', 1450.00, 'Textured dreadlocks with soft curls and a natural finish.', 'https://images.pexels.com/photos/6680474/pexels-photo-6680474.jpeg?cs=srgb&dl=pexels-truthvisual-6680474.jpg&fm=jpg'),
('Dreadlock Ponytail', 'Dreadlocks', 1400.00, 'Neat dreadlock ponytail with a polished back section.', 'https://images.pexels.com/photos/7061980/pexels-photo-7061980.jpeg?cs=srgb&dl=pexels-pnw-prod-7061980.jpg&fm=jpg'),
('Precision Cornrows', 'Cornrows', 1600.00, 'Tight precision cornrows with clean coastal styling.', 'https://images.pexels.com/photos/33350878/pexels-photo-33350878.jpeg?cs=srgb&dl=pexels-kold-shots-61080370-33350878.jpg&fm=jpg'),
('Side Cornrows', 'Cornrows', 1550.00, 'Side-parted cornrows with a sleek braided finish.', 'https://images.pexels.com/photos/5706984/pexels-photo-5706984.jpeg?cs=srgb&dl=pexels-wayne-fotografias-1812121-5706984.jpg&fm=jpg'),
('Feed-In Cornrows', 'Cornrows', 1650.00, 'Feed-in cornrows designed for a seamless natural look.', 'https://images.pexels.com/photos/31634214/pexels-photo-31634214.jpeg?cs=srgb&dl=pexels-_brunovisual-1157201511-31634214.jpg&fm=jpg'),
('Cornrow Knotless Braids', 'Cornrows', 1700.00, 'Knotless cornrow braids for comfort and polished texture.', 'https://images.pexels.com/photos/8422334/pexels-photo-8422334.jpeg?cs=srgb&dl=pexels-pavel-danilyuk-8422334.jpg&fm=jpg'),
('Textured Afro', 'Afro styles', 1200.00, 'Full textured afro cut with a modern shape-up.', 'https://images.pexels.com/photos/17464928/pexels-photo-17464928.jpeg?cs=srgb&dl=pexels-daniel-olivier-578240085-17464928.jpg&fm=jpg'),
('Shape-Up Afro', 'Afro styles', 1250.00, 'Afro shape-up with clean perimeter lines for a fresh look.', 'https://images.pexels.com/photos/33500088/pexels-photo-33500088.jpeg?cs=srgb&dl=pexels-akoonie-33500088.jpg&fm=jpg'),
('Afro Puff', 'Afro styles', 1100.00, 'Lifted afro puff with volume and definition for everyday wear.', 'https://images.pexels.com/photos/29329342/pexels-photo-29329342.jpeg?cs=srgb&dl=pexels-venus-29329342.jpg&fm=jpg'),
('Twisted Afro', 'Afro styles', 1300.00, 'Twisted afro texture enhanced with soft curl definition.', 'https://images.pexels.com/photos/6948143/pexels-photo-6948143.jpeg?cs=srgb&dl=pexels-kampus-6948143.jpg&fm=jpg'),
('360 Waves', 'Waves', 950.00, 'Classic 360 waves with glossy styling and crisp edges.', 'https://images.pexels.com/photos/28673482/pexels-photo-28673482.jpeg?cs=srgb&dl=pexels-wavy-revolution-57767604-28673482.jpg&fm=jpg'),
('Loose Waves', 'Waves', 980.00, 'Soft loose waves with natural texture for a relaxed finish.', 'https://images.pexels.com/photos/33505702/pexels-photo-33505702.jpeg?cs=srgb&dl=pexels-skypink-2152511671-33505702.jpg&fm=jpg'),
('Wave Line-Up', 'Waves', 920.00, 'Crisp wave line-up detail paired with a sleek cut.', 'https://images.pexels.com/photos/34750843/pexels-photo-34750843.jpeg?cs=srgb&dl=pexels-oyee-34750843.jpg&fm=jpg'),
('Deep Wave Texture', 'Waves', 1000.00, 'Rich wave texture styled for sharp, polished movement.', 'https://images.pexels.com/photos/9295864/pexels-photo-9295864.jpeg?cs=srgb&dl=pexels-wandfotografia-9295864.jpg&fm=jpg'),
('Box Braids', 'Braids', 1600.00, 'Classic box braids with even sections and polished edges.', 'https://images.pexels.com/photos/4443953/pexels-photo-4443953.jpeg?cs=srgb&dl=pexels-zura-modebadze-2828355-4443953.jpg&fm=jpg'),
('Fulani Braids', 'Braids', 1700.00, 'Fulani braid design with decorative beads and precise detail.', 'https://images.pexels.com/photos/7078204/pexels-photo-7078204.jpeg?cs=srgb&dl=pexels-n-voitkevich-7078204.jpg&fm=jpg'),
('Ghana Braids', 'Braids', 1650.00, 'Ghana braids with a sleek pattern and textured finish.', 'https://images.pexels.com/photos/4671331/pexels-photo-4671331.jpeg?cs=srgb&dl=pexels-lovetosmile-4671331.jpg&fm=jpg'),
('Braided Updo', 'Braids', 1750.00, 'Elegant braided updo styled for events or premium appointments.', 'https://images.pexels.com/photos/37115258/pexels-photo-37115258.jpeg?cs=srgb&dl=pexels-matilda-jacob-2151151510-37115258.jpg&fm=jpg'),
('Skin Buzz Cut', 'Buzz cuts', 750.00, 'Clean skin buzz cut with sharp edges and low maintenance.', 'https://images.pexels.com/photos/2853591/pexels-photo-2853591.jpeg?cs=srgb&dl=pexels-alvincaal-2853591.jpg&fm=jpg'),
('Temple Fade Buzz', 'Buzz cuts', 800.00, 'Buzz cut with a temple fade for a crisp modern finish.', 'https://images.pexels.com/photos/6053592/pexels-photo-6053592.jpeg?cs=srgb&dl=pexels-toni-6053592.jpg&fm=jpg'),
('Textured Buzz', 'Buzz cuts', 820.00, 'Short textured buzz cut with a soft top for dimension.', 'https://images.pexels.com/photos/5700044/pexels-photo-5700044.jpeg?cs=srgb&dl=pexels-cottonbro-5700044.jpg&fm=jpg'),
('Buzz with Line', 'Buzz cuts', 850.00, 'Sharp buzz cut detail with a bold side line accent.', 'https://images.pexels.com/photos/2868202/pexels-photo-2868202.jpeg?cs=srgb&dl=pexels-joshua-oliver-1458495-2868202.jpg&fm=jpg'),
('Taper Fade with Beard', 'Taper fades', 980.00, 'Classic taper fade paired with a well-groomed beard.', 'https://images.pexels.com/photos/12706272/pexels-photo-12706272.jpeg?cs=srgb&dl=pexels-iamluisao-12706272.jpg&fm=jpg'),
('Brooklyn Taper Fade', 'Taper fades', 1000.00, 'Brooklyn taper fade with defined edges and an urban feel.', 'https://images.pexels.com/photos/7447120/pexels-photo-7447120.jpeg?cs=srgb&dl=pexels-gustavo-fring-7447120.jpg&fm=jpg'),
('Curly Taper Fade', 'Taper fades', 1050.00, 'Taper fade with curly texture on top and clean sides.', 'https://images.pexels.com/photos/7447142/pexels-photo-7447142.jpeg?cs=srgb&dl=pexels-gustavo-fring-7447142.jpg&fm=jpg'),
('Taper Fade Mohawk', 'Taper fades', 1100.00, 'Taper fade mohawk with bold height and contrast.', 'https://images.pexels.com/photos/32351058/pexels-photo-32351058.jpeg?cs=srgb&dl=pexels-sephina-cornwall-759251776-32351058.jpg&fm=jpg'),
('Retwisted Locs', 'Loc retwist', 1450.00, 'Freshly retwisted locs with neat parting and shine.', 'https://images.pexels.com/photos/7061998/pexels-photo-7061998.jpeg?cs=srgb&dl=pexels-pnw-prod-7061998.jpg&fm=jpg'),
('Fresh Loc Retwist', 'Loc retwist', 1500.00, 'A refreshed loc retwist with clean edges and polished scalp.', 'https://images.pexels.com/photos/34111582/pexels-photo-34111582.jpeg?cs=srgb&dl=pexels-ion-photography-473937-34111582.jpg&fm=jpg'),
('Short Loc Retwist', 'Loc retwist', 1400.00, 'Short loc retwist designed for low maintenance and strong texture.', 'https://images.pexels.com/photos/5417794/pexels-photo-5417794.jpeg?cs=srgb&dl=pexels-tubarones-5417794.jpg&fm=jpg'),
('Loc Retwist Updo', 'Loc retwist', 1550.00, 'Loc retwist styled into an elegant updo for special occasions.', 'https://images.pexels.com/photos/7062000/pexels-photo-7062000.jpeg?cs=srgb&dl=pexels-pnw-prod-7062000.jpg&fm=jpg'),
('Passion Twists', 'Female braiding styles', 1700.00, 'Soft passion twists with definition and feminine flair.', 'https://images.pexels.com/photos/14931950/pexels-photo-14931950.jpeg?cs=srgb&dl=pexels-thapelo-boateng-233479440-14931950.jpg&fm=jpg'),
('Triangle Part Braids', 'Female braiding styles', 1650.00, 'Triangle part braids with a sculpted geometric arrangement.', 'https://images.pexels.com/photos/33350878/pexels-photo-33350878.jpeg?cs=srgb&dl=pexels-kold-shots-61080370-33350878.jpg&fm=jpg'),
('Jazz Braids', 'Female braiding styles', 1750.00, 'Jazz braids with volume and decorative styling details.', 'https://images.pexels.com/photos/7078204/pexels-photo-7078204.jpeg?cs=srgb&dl=pexels-n-voitkevich-7078204.jpg&fm=jpg'),
('Crochet Braids', 'Female braiding styles', 1800.00, 'Crochet braids crafted for texture, length, and easy styling.', 'https://images.pexels.com/photos/4443953/pexels-photo-4443953.jpeg?cs=srgb&dl=pexels-zura-modebadze-2828355-4443953.jpg&fm=jpg'),
('Mini Fade', 'Kids haircuts', 700.00, 'Kid-friendly mini fade with soft, safe edges.', 'https://images.pexels.com/photos/7697357/pexels-photo-7697357.jpeg?cs=srgb&dl=pexels-rdne-7697357.jpg&fm=jpg'),
('Kid\'s Cornrows', 'Kids haircuts', 750.00, 'Gentle kids cornrows designed for comfort and style.', 'https://images.pexels.com/photos/7697398/pexels-photo-7697398.jpeg?cs=srgb&dl=pexels-rdne-7697398.jpg&fm=jpg'),
('Kids Buzz Cut', 'Kids haircuts', 650.00, 'Simple and cool kids buzz cut for easy morning routines.', 'https://images.pexels.com/photos/7697362/pexels-photo-7697362.jpeg?cs=srgb&dl=pexels-rdne-7697362.jpg&fm=jpg'),
('Youthful Afro Trim', 'Kids haircuts', 720.00, 'A neat youth afro trim that keeps natural texture healthy.', 'https://images.pexels.com/photos/7697365/pexels-photo-7697365.jpeg?cs=srgb&dl=pexels-rdne-7697365.jpg&fm=jpg');

INSERT INTO services (name, category, description, price) VALUES
('Luxury Haircut', 'Haircut', 'Personalized haircut with premium finish and styling.', 1200.00),
('Relaxed Beard Trim', 'Beard grooming', 'Detailed beard shaping and skin care treatment.', 500.00),
('Kids Cut', 'Kids haircuts', 'Gentle children''s haircut with playful styling options.', 600.00),
('Wash & Style', 'Hair washing', 'Deep wash, hydrating conditioner and blow dry style.', 700.00),
('Premium Grooming Package', 'Premium packages', 'Full barber service with haircut, beard trim and scalp massage.', 2000.00);

INSERT INTO testimonials (name, role, message, rating) VALUES
('Brian N.', 'Student', 'The barbers are professional and the online booking was smooth. The fade was perfect.', 5),
('Mercy K.', 'Entrepreneur', 'I loved the attention to detail during my braiding appointment. Highly recommended.', 5),
('Joseph O.', 'Driver', 'Fantastic service and clean environment. My haircut always looks fresh.', 5);

INSERT INTO contact_messages (name, email, phone, message) VALUES
('Grace Charo', 'grace@example.com', '+254700000003', 'I would like to book a ladies braiding session for this weekend.'),
('Sam Kamau', 'sam@example.com', '+254700000004', 'Can I reschedule my appointment to Saturday afternoon?');
