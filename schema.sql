SET time_zone = '+08:00';

-- USERS (SaaS tenants)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login_id VARCHAR(50) UNIQUE,
  username VARCHAR(100),
  email VARCHAR(150) UNIQUE,
  password_hash VARCHAR(255),
  plan ENUM('free','pro','business') DEFAULT 'free',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- MONITORED TARGETS (per user)
CREATE TABLE monitored_targets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  platform ENUM('tiktok','instagram'),
  target_type ENUM('account','hashtag'),
  target_value VARCHAR(255),
  is_active TINYINT(1) DEFAULT 1,
  last_scraped_at DATETIME NULL,
  UNIQUE KEY(user_id, platform, target_type, target_value),
  INDEX(user_id, is_active)
);

-- VIDEO DATA
CREATE TABLE video_analytics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  target_id INT NOT NULL,
  post_id VARCHAR(100),
  publish_time DATETIME,
  likes INT DEFAULT 0,
  comments INT DEFAULT 0,
  shares INT DEFAULT 0,
  saves INT DEFAULT 0,
  views INT DEFAULT 0,
  engagement_rate DECIMAL(10,4) DEFAULT 0,
  quality_score DECIMAL(10,2) DEFAULT 0,
  UNIQUE KEY(post_id),
  INDEX(user_id, quality_score),
  FOREIGN KEY (target_id) REFERENCES monitored_targets(id) ON DELETE CASCADE
);

-- SUBSCRIPTIONS
CREATE TABLE subscriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  plan ENUM('free','pro','business'),
  status ENUM('active','past_due','canceled'),
  started_at DATETIME,
  expires_at DATETIME
);

-- BILLING EVENTS
CREATE TABLE billing_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  event_type VARCHAR(50),
  amount DECIMAL(10,2),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
