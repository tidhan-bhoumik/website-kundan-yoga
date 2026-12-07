CREATE TABLE IF NOT EXISTS blogs (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL, slug VARCHAR(220) NOT NULL UNIQUE,
  excerpt VARCHAR(300), content MEDIUMTEXT, image VARCHAR(255), category VARCHAR(80),
  meta_title VARCHAR(200), meta_description VARCHAR(300),
  status ENUM('draft','published') DEFAULT 'published', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, location VARCHAR(120), message TEXT NOT NULL,
  rating TINYINT DEFAULT 5, photo VARCHAR(255), status ENUM('active','inactive') DEFAULT 'active', sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS programs (
  id INT AUTO_INCREMENT PRIMARY KEY, category ENUM('teacher_training','wellness','classes','workshops') NOT NULL,
  title VARCHAR(160) NOT NULL, description TEXT, fees VARCHAR(40), duration VARCHAR(60), highlights VARCHAR(255),
  mode VARCHAR(30) DEFAULT 'Online', status ENUM('active','inactive') DEFAULT 'active', sort_order INT DEFAULT 0
) CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS class_slots (
  id INT AUTO_INCREMENT PRIMARY KEY, session ENUM('morning','evening') NOT NULL, time_range VARCHAR(40) NOT NULL, sort_order INT DEFAULT 0
) CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS gallery (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160), image VARCHAR(255) NOT NULL, status ENUM('active','inactive') DEFAULT 'active',
  sort_order INT DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120), phone VARCHAR(30), email VARCHAR(150), interest VARCHAR(120),
  message TEXT, status ENUM('new','contacted','closed') DEFAULT 'new', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4;

INSERT INTO programs (category,title,description,fees,duration,highlights,mode,sort_order) VALUES
('teacher_training','Certificate Program','Foundational knowledge and practice for aspiring yoga teachers.','$250','200 Hr','Basics of Yoga (Theory + Practical)','Online',1),
('wellness','Prenatal & Postnatal Yoga',NULL,'$250','3 Months','Asan + Pranayam + Meditation + Chanting','Online',1),
('wellness','Therapeutic Yoga',NULL,'$100','1 Month','According to Disorder','Online',2),
('workshops','Yoga Workshops',NULL,'$10','2-5 Days','Kundalini Yoga, Chair Yoga, Yajna Karma Kand, Garv Sanskaar etc','Online',1),
('workshops','Advance Yoga Session',NULL,'$10','1.5 Hr (Saturday & Sunday)','Asan','Online',2);
INSERT INTO class_slots (session,time_range,sort_order) VALUES
('morning','5:30-6:20 AM',1),('morning','6:30-7:20 AM',2),('morning','7:30-8:20 AM',3),('morning','8:30-9:20 AM',4),
('evening','4:30-5:20 PM',1),('evening','5:30-6:20 PM',2),('evening','6:30-7:20 PM',3),('evening','7:30-8:20 PM',4);
INSERT INTO blogs (title,slug,excerpt,content,category,status) VALUES
('Yoga Is More Than Physical Exercise','yoga-is-more-than-physical-exercise','Yoga is a journey of awareness, discipline and balance. Here is how the four parts of practice fit together.',
'<p>Yoga is not limited to physical postures. It is a holistic discipline that can influence the way we move, breathe, think, act and live.</p><h3>Body</h3><p>Develop strength, flexibility, mobility and physical awareness.</p><h3>Breath</h3><p>Cultivate conscious breathing and greater awareness of the breath.</p><h3>Mind</h3><p>Develop concentration, relaxation and mental clarity.</p><h3>Lifestyle</h3><p>Bring yogic awareness and discipline into everyday life.</p>','Yoga Basics','published');
