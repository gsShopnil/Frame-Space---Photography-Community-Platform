CREATE DATABASE IF NOT EXISTS framespace_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE framespace_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  location VARCHAR(100) DEFAULT '',
  bio TEXT,
  interests VARCHAR(255) DEFAULT '',
  avatar VARCHAR(255) NOT NULL DEFAULT 'assets/images/avatars/spotlight-photographer.jpg',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS photos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  caption TEXT NOT NULL,
  story TEXT,
  camera_info VARCHAR(120) DEFAULT '',
  category VARCHAR(50) NOT NULL,
  location VARCHAR(120) NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_photos_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS photo_likes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  photo_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_photo_user_like (photo_id, user_id),
  CONSTRAINT fk_likes_photo FOREIGN KEY (photo_id) REFERENCES photos(id) ON DELETE CASCADE,
  CONSTRAINT fk_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favourites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  photo_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_photo_user_fav (photo_id, user_id),
  CONSTRAINT fk_fav_photo FOREIGN KEY (photo_id) REFERENCES photos(id) ON DELETE CASCADE,
  CONSTRAINT fk_fav_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  photo_id INT NOT NULL,
  user_id INT NOT NULL,
  comment_text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_comments_photo FOREIGN KEY (photo_id) REFERENCES photos(id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO users (id, username, full_name, email, password_hash, location, bio, interests, avatar) VALUES
(1, 'gsshopnil', 'Galib Shahriar Shopnil', 'shopnil@framespace.local', '', 'Dhaka, Bangladesh', 'Visual Storyteller', 'Street, Documentary, Natural Light', 'assets/images/avatars/spotlight-photographer.jpg'),
(2, 'Tanjirhaw', 'Tanjir Hawlader', 'tanjir@framespace.local', '', 'Dhaka, Bangladesh', 'Street and urban storyteller drawn to monsoon reflections, shadows, and night markets.', 'Street, Night Photography, 35mm', 'assets/images/avatars/spotlight-photographer.jpg'),
(3, 'tariqportraits', 'Tariq Hasan', 'tariq@framespace.local', '', 'Chattogram, Bangladesh', 'Portrait photographer exploring human expression through soft window light and minimalism.', 'Portrait, Monochrome, Editorial', 'assets/images/avatars/spotlight-photographer.jpg'),
(4, 'samiraarch', 'Samira Chowdhury', 'samira@framespace.local', '', 'Rajshahi, Bangladesh', 'Architectural observer focused on geometry, brutalist concrete, and quiet public spaces.', 'Architecture, Minimalism, Geometry', 'assets/images/avatars/spotlight-photographer.jpg');

INSERT IGNORE INTO photos (id, user_id, title, caption, story, camera_info, category, location, image_path, created_at) VALUES
(1, 1, 'Lightspeed', 'long exposure', 'I arrived at the riverbank around 5:40 AM while the mist was still thick above the water. Waiting nearly forty minutes in silence allowed the boatmen to settle into their rhythm before the first warm sunlight broke through the haze.', '50mm f/2.8 • 1/250s • ISO 400', 'Landscape', 'Dhaka, Bangladesh', 'assets/images/photos/upload-1.jpg', '2026-11-18 06:30:00'),
(2, 3, 'Window Light Study', 'Natural afternoon light cutting across a quiet studio corner.', 'Without any studio strobes or reflectors, a single north-facing wooden window created soft contrast across the frame. I metered for the highlights so the surrounding shadows stayed deep and contemplative.', '85mm f/1.8 • 1/320s • ISO 200', 'Portrait', 'Chattogram, Bangladesh', 'assets/images/photos/upload-2.jpg', '2026-11-17 15:20:00'),
(3, 4, 'Concrete Geometry', 'Sharp afternoon shadows tracing lines across raw modernist concrete.', 'Between 3:30 PM and 4:00 PM, the sun cuts across this courtyard at a forty-five-degree angle. I framed strictly along the diagonal shadow line to turn static concrete into a quiet study of rhythm and light.', '28mm f/5.6 • 1/500s • ISO 100', 'Architecture', 'Rajshahi, Bangladesh', 'assets/images/photos/upload-3.jpg', '2026-11-15 16:00:00'),
(4, 2, 'Dogs of Chernobyl by Megadeath', 'Rain-slicked pavement mirroring warm evening streetlamps after a sudden downpour.', 'Shot just minutes after a heavy evening downpour in Old Dhaka, when the empty pavement turned into a dark mirror for warm sodium streetlights and passing rickshaws. Getting low near the puddle brought the reflections alive.', '35mm f/2.0 • 1/125s • ISO 800', 'Street', 'Old Dhaka, Bangladesh', 'assets/images/photos/featured-street.jpg', '2026-11-14 19:15:00'),
(5, 2, 'Dusk on Old Streets', 'A brief pause in evening traffic as mist settles between old brick storefronts.', 'Blue hour lasts barely fifteen minutes in the city. Standing near a tea stall with a fixed 35mm lens, I waited for the street lights to warm up just as commuters began heading home.', '35mm f/2.0 • 1/100s • ISO 640', 'Street', 'Dhaka, Bangladesh', 'assets/images/photos/hero-frame.jpg', '2026-11-12 17:45:00'),
(6, 1, 'Tea Valley Morning', 'Soft golden mist drifting above hillside tea leaves at first light.', 'Walking the narrow ridge paths in Sreemangal at dawn rewards patience. As the sun cleared the eastern hills, layers of golden mist lingered in the lower valleys for just a few minutes before vanishing.', '50mm f/4.0 • 1/200s • ISO 200', 'Nature', 'Sreemangal, Bangladesh', 'assets/images/photos/upload-4.jpg', '2026-11-10 06:10:00');

INSERT IGNORE INTO photo_likes (photo_id, user_id) VALUES
(1, 2), (1, 3),
(2, 1),
(4, 1), (4, 3), (4, 4),
(6, 2);

INSERT IGNORE INTO comments (id, photo_id, user_id, comment_text, created_at) VALUES
(1, 1, 2, 'The morning mist on the water feels so peaceful.', '2026-11-18 09:00:00'),
(2, 1, 3, 'Love the tonal separation in the background boats.', '2026-11-19 11:30:00'),
(3, 2, 1, 'Soft directional light never fails. Great framing.', '2026-11-18 14:15:00'),
(4, 4, 4, 'The warm reflections against dark asphalt look cinematic.', '2026-11-15 10:00:00'),
(5, 6, 3, 'Golden hour in Sreemangal always hits different.', '2026-11-11 08:20:00');