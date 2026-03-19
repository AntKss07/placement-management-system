-- ============================================================
-- SMART PLACEMENT MANAGEMENT SYSTEM — DATABASE SCHEMA
-- Database: placement_db | MySQL 8.0 via XAMPP
-- ============================================================

CREATE DATABASE IF NOT EXISTS placement_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE placement_db;

SET FOREIGN_KEY_CHECKS = 0;

-- ═══════════════════════════════════════
-- CATEGORY 1: USER MANAGEMENT (8 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS admin (
  admin_id     INT PRIMARY KEY AUTO_INCREMENT,
  username     VARCHAR(50) UNIQUE NOT NULL,
  password     VARCHAR(255) NOT NULL,
  email        VARCHAR(100) UNIQUE NOT NULL,
  full_name    VARCHAR(100),
  profile_photo VARCHAR(255),
  last_login   DATETIME,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS companies (
  company_id   INT PRIMARY KEY AUTO_INCREMENT,
  name         VARCHAR(150) NOT NULL,
  logo         VARCHAR(255),
  industry     VARCHAR(100),
  description  TEXT,
  address      TEXT,
  city         VARCHAR(100),
  state        VARCHAR(100),
  latitude     DECIMAL(10,8),
  longitude    DECIMAL(11,8),
  map_url      TEXT,
  website      VARCHAR(255),
  hr_name      VARCHAR(100),
  hr_email     VARCHAR(100) UNIQUE NOT NULL,
  hr_password  VARCHAR(255) NOT NULL,
  hr_phone     VARCHAR(20),
  founded_year YEAR,
  employee_count VARCHAR(50),
  status       ENUM('active','inactive') DEFAULT 'active',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
  student_id          INT PRIMARY KEY AUTO_INCREMENT,
  roll_no             VARCHAR(20) UNIQUE NOT NULL,
  name                VARCHAR(100) NOT NULL,
  email               VARCHAR(100) UNIQUE NOT NULL,
  password            VARCHAR(255) NOT NULL,
  phone               VARCHAR(20),
  dob                 DATE,
  gender              ENUM('Male','Female','Other'),
  department          ENUM('CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML','OTHER'),
  tenth_percentage    DECIMAL(5,2),
  twelfth_percentage  DECIMAL(5,2),
  cgpa                DECIMAL(4,2),
  current_arrears     INT DEFAULT 0,
  history_of_arrears  INT DEFAULT 0,
  gap_years           INT DEFAULT 0,
  photo               VARCHAR(255),
  resume_path         VARCHAR(255),
  github_url          VARCHAR(255),
  linkedin_url        VARCHAR(255),
  portfolio_url       VARCHAR(255),
  address             TEXT,
  city                VARCHAR(100),
  state               VARCHAR(100),
  is_placed           TINYINT(1) DEFAULT 0,
  status              ENUM('active','inactive','placed') DEFAULT 'active',
  profile_completion  INT DEFAULT 0,
  verification_status ENUM('pending','verified','rejected') DEFAULT 'pending',
  total_xp            INT DEFAULT 0,
  level_name          VARCHAR(50) DEFAULT 'Fresher',
  created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS placement_officers (
  officer_id   INT PRIMARY KEY AUTO_INCREMENT,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(100) UNIQUE NOT NULL,
  password     VARCHAR(255) NOT NULL,
  phone        VARCHAR(20),
  department   ENUM('CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML','ALL') DEFAULT 'ALL',
  photo        VARCHAR(255),
  status       ENUM('active','inactive') DEFAULT 'active',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alumni_mentors (
  mentor_id       INT PRIMARY KEY AUTO_INCREMENT,
  student_id      INT DEFAULT NULL,
  name            VARCHAR(100) NOT NULL,
  email           VARCHAR(100) UNIQUE NOT NULL,
  password        VARCHAR(255) NOT NULL,
  company         VARCHAR(150),
  job_role        VARCHAR(150),
  graduation_year YEAR,
  expertise       JSON,
  availability    JSON,
  bio             TEXT,
  photo           VARCHAR(255),
  linkedin_url    VARCHAR(255),
  is_verified     TINYINT(1) DEFAULT 0,
  rating          DECIMAL(3,2) DEFAULT 0.00,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS industry_experts (
  expert_id       INT PRIMARY KEY AUTO_INCREMENT,
  name            VARCHAR(100) NOT NULL,
  email           VARCHAR(100) UNIQUE NOT NULL,
  password        VARCHAR(255) NOT NULL,
  company         VARCHAR(150),
  designation     VARCHAR(150),
  domain          VARCHAR(100),
  expertise_areas JSON,
  bio             TEXT,
  photo           VARCHAR(255),
  linkedin_url    VARCHAR(255),
  is_verified     TINYINT(1) DEFAULT 0,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_sessions (
  session_id  VARCHAR(128) PRIMARY KEY,
  user_id     INT NOT NULL,
  user_type   ENUM('admin','company','student','officer','mentor','expert') NOT NULL,
  ip_address  VARCHAR(45),
  user_agent  TEXT,
  login_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  is_active   TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_activity_logs (
  log_id     INT PRIMARY KEY AUTO_INCREMENT,
  user_id    INT NOT NULL,
  user_type  ENUM('admin','company','student','officer','mentor','expert') NOT NULL,
  action     VARCHAR(255) NOT NULL,
  table_name VARCHAR(100),
  record_id  INT,
  old_value  JSON,
  new_value  JSON,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 2: ELIGIBILITY (2 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS company_eligibility (
  eligibility_id      INT PRIMARY KEY AUTO_INCREMENT,
  company_id          INT NOT NULL UNIQUE,
  min_10th            DECIMAL(5,2) DEFAULT 0,
  min_12th            DECIMAL(5,2) DEFAULT 0,
  min_cgpa            DECIMAL(4,2) DEFAULT 0,
  max_arrears         INT DEFAULT 0,
  allowed_departments JSON,
  min_age             INT DEFAULT 18,
  max_age             INT DEFAULT 30,
  gap_years_allowed   INT DEFAULT 0,
  other_requirements  TEXT,
  updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(company_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS job_specific_eligibility (
  jse_id              INT PRIMARY KEY AUTO_INCREMENT,
  job_id              INT NOT NULL UNIQUE,
  min_10th            DECIMAL(5,2),
  min_12th            DECIMAL(5,2),
  min_cgpa            DECIMAL(4,2),
  max_arrears         INT,
  allowed_departments JSON,
  other_requirements  TEXT
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 3: JOBS & APPLICATIONS (5 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS job_postings (
  job_id               INT PRIMARY KEY AUTO_INCREMENT,
  company_id           INT NOT NULL,
  job_title            VARCHAR(200) NOT NULL,
  job_description      TEXT,
  job_type             ENUM('Full-time','Internship','Part-time','Contract') DEFAULT 'Full-time',
  total_vacancies      INT NOT NULL,
  filled_positions     INT DEFAULT 0,
  remaining_vacancies  INT NOT NULL,
  package_ctc          VARCHAR(100),
  package_min          DECIMAL(10,2),
  package_max          DECIMAL(10,2),
  location             VARCHAR(200),
  required_skills      JSON,
  application_deadline DATE NOT NULL,
  is_featured          TINYINT(1) DEFAULT 0,
  status               ENUM('open','closed','expired','draft') DEFAULT 'open',
  created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(company_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS applications (
  application_id     INT PRIMARY KEY AUTO_INCREMENT,
  job_id             INT NOT NULL,
  student_id         INT NOT NULL,
  company_id         INT NOT NULL,
  cover_letter       TEXT,
  resume_path        VARCHAR(255),
  application_status ENUM(
    'Applied','Under Review','Shortlisted',
    'Interview Scheduled','Selected','Rejected',
    'Offer Received','Accepted','Declined','Withdrawn'
  ) DEFAULT 'Applied',
  applied_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_application (job_id, student_id),
  FOREIGN KEY (job_id)      REFERENCES job_postings(job_id),
  FOREIGN KEY (student_id)  REFERENCES students(student_id),
  FOREIGN KEY (company_id)  REFERENCES companies(company_id)
) ENGINE=InnoDB;

-- Trigger: auto-decrement vacancy + auto-close when full
DELIMITER //
CREATE TRIGGER IF NOT EXISTS trg_vacancy_decrement
AFTER INSERT ON applications
FOR EACH ROW
BEGIN
  UPDATE job_postings
    SET filled_positions    = filled_positions + 1,
        remaining_vacancies = remaining_vacancies - 1
  WHERE job_id = NEW.job_id;

  UPDATE job_postings
    SET status = 'closed'
  WHERE job_id = NEW.job_id
    AND remaining_vacancies <= 0;
END//
DELIMITER ;

CREATE TABLE IF NOT EXISTS application_status_history (
  history_id        INT PRIMARY KEY AUTO_INCREMENT,
  application_id    INT NOT NULL,
  old_status        VARCHAR(50),
  new_status        VARCHAR(50) NOT NULL,
  changed_by_type   ENUM('admin','company','student','system'),
  changed_by_id     INT,
  comments          TEXT,
  changed_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (application_id) REFERENCES applications(application_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS saved_jobs (
  saved_id   INT PRIMARY KEY AUTO_INCREMENT,
  student_id INT NOT NULL,
  job_id     INT NOT NULL,
  saved_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_saved (student_id, job_id),
  FOREIGN KEY (student_id) REFERENCES students(student_id),
  FOREIGN KEY (job_id)     REFERENCES job_postings(job_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS job_views (
  view_id    INT PRIMARY KEY AUTO_INCREMENT,
  job_id     INT NOT NULL,
  student_id INT,
  ip_address VARCHAR(45),
  viewed_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_id) REFERENCES job_postings(job_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 4: INTERVIEWS (3 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS interviews (
  interview_id        INT PRIMARY KEY AUTO_INCREMENT,
  application_id      INT NOT NULL,
  student_id          INT NOT NULL,
  company_id          INT NOT NULL,
  interview_date      DATE NOT NULL,
  interview_time      TIME NOT NULL,
  interview_mode      ENUM('Online','Offline','Hybrid') DEFAULT 'Online',
  interview_location  TEXT,
  meeting_link        VARCHAR(500),
  interviewer_name    VARCHAR(100),
  round_number        INT DEFAULT 1,
  round_type          ENUM('Technical','HR','Aptitude','Group Discussion','Final') DEFAULT 'Technical',
  instructions        TEXT,
  status              ENUM('Scheduled','Completed','Cancelled','Rescheduled','No Show') DEFAULT 'Scheduled',
  reminder_24h_sent   TINYINT(1) DEFAULT 0,
  reminder_1h_sent    TINYINT(1) DEFAULT 0,
  created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (application_id) REFERENCES applications(application_id),
  FOREIGN KEY (student_id)     REFERENCES students(student_id),
  FOREIGN KEY (company_id)     REFERENCES companies(company_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS interview_feedback (
  feedback_id           INT PRIMARY KEY AUTO_INCREMENT,
  interview_id          INT NOT NULL,
  company_id            INT NOT NULL,
  student_id            INT NOT NULL,
  technical_rating      INT CHECK (technical_rating BETWEEN 1 AND 5),
  communication_rating  INT CHECK (communication_rating BETWEEN 1 AND 5),
  attitude_rating       INT CHECK (attitude_rating BETWEEN 1 AND 5),
  overall_rating        INT CHECK (overall_rating BETWEEN 1 AND 5),
  strengths             TEXT,
  weaknesses            TEXT,
  recommendation        ENUM('Strongly Recommend','Recommend','Neutral','Not Recommend'),
  notes                 TEXT,
  created_at            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (interview_id) REFERENCES interviews(interview_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS interview_experiences (
  experience_id    INT PRIMARY KEY AUTO_INCREMENT,
  company_id       INT NOT NULL,
  student_id       INT NOT NULL,
  job_role         VARCHAR(200),
  interview_rounds INT,
  questions_asked  TEXT,
  difficulty_level ENUM('Easy','Medium','Hard','Very Hard'),
  outcome          ENUM('Selected','Rejected','Waitlisted'),
  tips             TEXT,
  helpful_votes    INT DEFAULT 0,
  is_approved      TINYINT(1) DEFAULT 0,
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(company_id),
  FOREIGN KEY (student_id) REFERENCES students(student_id)
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 5: PLACEMENT & OFFERS (3 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS placements (
  placement_id      INT PRIMARY KEY AUTO_INCREMENT,
  student_id        INT NOT NULL UNIQUE,
  company_id        INT NOT NULL,
  job_id            INT NOT NULL,
  package           DECIMAL(10,2),
  joining_date      DATE,
  offer_letter_path VARCHAR(255),
  status            ENUM('Pending','Confirmed','Joined','Declined') DEFAULT 'Pending',
  placed_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id),
  FOREIGN KEY (company_id) REFERENCES companies(company_id),
  FOREIGN KEY (job_id)     REFERENCES job_postings(job_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS offer_letters (
  offer_id          INT PRIMARY KEY AUTO_INCREMENT,
  placement_id      INT NOT NULL,
  student_id        INT NOT NULL,
  company_id        INT NOT NULL,
  offer_letter_path VARCHAR(255) NOT NULL,
  student_response  ENUM('Pending','Accepted','Declined') DEFAULT 'Pending',
  response_date     DATETIME,
  uploaded_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (placement_id) REFERENCES placements(placement_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS placement_confirmations (
  confirmation_id INT PRIMARY KEY AUTO_INCREMENT,
  placement_id    INT NOT NULL,
  confirmed_by    ENUM('admin','company','student'),
  confirmed_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  notes           TEXT,
  FOREIGN KEY (placement_id) REFERENCES placements(placement_id)
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 6: COMMUNICATION (4 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS email_logs (
  log_id          INT PRIMARY KEY AUTO_INCREMENT,
  recipient_email VARCHAR(100) NOT NULL,
  recipient_type  ENUM('student','company','admin','officer','mentor','expert'),
  recipient_id    INT,
  subject         VARCHAR(255) NOT NULL,
  template_used   VARCHAR(100),
  status          ENUM('sent','failed','queued') DEFAULT 'queued',
  error_message   TEXT,
  sent_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  notification_id INT PRIMARY KEY AUTO_INCREMENT,
  user_id         INT NOT NULL,
  user_type       ENUM('admin','company','student','officer','mentor','expert') NOT NULL,
  title           VARCHAR(255) NOT NULL,
  message         TEXT NOT NULL,
  type            ENUM('application','interview','job','system','achievement','deadline') DEFAULT 'system',
  link            VARCHAR(500),
  is_read         TINYINT(1) DEFAULT 0,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
  message_id    INT PRIMARY KEY AUTO_INCREMENT,
  sender_id     INT NOT NULL,
  sender_type   ENUM('admin','company','student','officer','mentor','expert') NOT NULL,
  receiver_id   INT NOT NULL,
  receiver_type ENUM('admin','company','student','officer','mentor','expert') NOT NULL,
  message_text  TEXT,
  attachment    VARCHAR(255),
  is_read       TINYINT(1) DEFAULT 0,
  sent_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcements (
  announcement_id   INT PRIMARY KEY AUTO_INCREMENT,
  title             VARCHAR(255) NOT NULL,
  content           TEXT NOT NULL,
  target_audience   ENUM('all','students','companies','specific_dept') DEFAULT 'all',
  target_department VARCHAR(100),
  priority          ENUM('low','normal','high','urgent') DEFAULT 'normal',
  created_by        INT NOT NULL,
  expires_at        DATETIME,
  created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 7: STUDENT PORTFOLIO (5 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS student_skills (
  skill_id          INT PRIMARY KEY AUTO_INCREMENT,
  student_id        INT NOT NULL,
  skill_name        VARCHAR(100) NOT NULL,
  proficiency_level ENUM('Beginner','Intermediate','Advanced','Expert') DEFAULT 'Intermediate',
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_projects (
  project_id    INT PRIMARY KEY AUTO_INCREMENT,
  student_id    INT NOT NULL,
  project_title VARCHAR(200) NOT NULL,
  description   TEXT,
  tech_stack    VARCHAR(500),
  github_link   VARCHAR(255),
  live_link     VARCHAR(255),
  start_date    DATE,
  end_date      DATE,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_certificates (
  cert_id      INT PRIMARY KEY AUTO_INCREMENT,
  student_id   INT NOT NULL,
  cert_title   VARCHAR(200) NOT NULL,
  issuing_org  VARCHAR(200),
  issue_date   DATE,
  cert_file    VARCHAR(255),
  cert_url     VARCHAR(255),
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_education (
  edu_id           INT PRIMARY KEY AUTO_INCREMENT,
  student_id       INT NOT NULL,
  level            ENUM('10th','12th','Diploma','UG','PG'),
  institution      VARCHAR(200),
  board_university VARCHAR(200),
  percentage       DECIMAL(5,2),
  year_of_passing  YEAR,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS resume_versions (
  version_id     INT PRIMARY KEY AUTO_INCREMENT,
  student_id     INT NOT NULL,
  resume_path    VARCHAR(255) NOT NULL,
  version_number INT DEFAULT 1,
  is_current     TINYINT(1) DEFAULT 1,
  uploaded_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 8: ASSESSMENTS & GAMIFICATION (5 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS skill_assessments (
  assessment_id   INT PRIMARY KEY AUTO_INCREMENT,
  student_id      INT NOT NULL,
  skill_name      VARCHAR(100) NOT NULL,
  score           INT NOT NULL,
  total_questions INT NOT NULL,
  correct_answers INT NOT NULL,
  time_taken_secs INT,
  test_date       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS assessment_questions (
  question_id    INT PRIMARY KEY AUTO_INCREMENT,
  skill_category VARCHAR(100) NOT NULL,
  question_text  TEXT NOT NULL,
  option_a       VARCHAR(500),
  option_b       VARCHAR(500),
  option_c       VARCHAR(500),
  option_d       VARCHAR(500),
  correct_option CHAR(1),
  difficulty     ENUM('Easy','Medium','Hard') DEFAULT 'Medium',
  explanation    TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_achievements (
  achievement_id    INT PRIMARY KEY AUTO_INCREMENT,
  student_id        INT NOT NULL,
  badge_name        VARCHAR(100) NOT NULL,
  badge_description TEXT,
  badge_icon        VARCHAR(100),
  badge_tier        ENUM('Bronze','Silver','Gold','Platinum','Legendary') DEFAULT 'Bronze',
  xp_awarded        INT DEFAULT 25,
  earned_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gamification_quests (
  quest_id     INT PRIMARY KEY AUTO_INCREMENT,
  quest_name   VARCHAR(200) NOT NULL,
  description  TEXT,
  quest_type   ENUM('daily','weekly','one-time','secret') NOT NULL,
  requirements JSON,
  reward_type  ENUM('xp','badge','voucher') NOT NULL,
  xp_reward    INT DEFAULT 50,
  badge_reward VARCHAR(100),
  difficulty   ENUM('easy','medium','hard','legendary') DEFAULT 'medium',
  is_active    TINYINT(1) DEFAULT 1,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_quest_progress (
  progress_id  INT PRIMARY KEY AUTO_INCREMENT,
  student_id   INT NOT NULL,
  quest_id     INT NOT NULL,
  progress_data JSON,
  is_completed TINYINT(1) DEFAULT 0,
  completed_at DATETIME,
  UNIQUE KEY unique_progress (student_id, quest_id),
  FOREIGN KEY (student_id) REFERENCES students(student_id),
  FOREIGN KEY (quest_id)   REFERENCES gamification_quests(quest_id)
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 9: REVIEWS, STORIES, MENTORSHIP (5 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS company_reviews (
  review_id             INT PRIMARY KEY AUTO_INCREMENT,
  company_id            INT NOT NULL,
  student_id            INT NOT NULL,
  rating                INT CHECK (rating BETWEEN 1 AND 5),
  review_text           TEXT,
  work_culture_rating   INT CHECK (work_culture_rating BETWEEN 1 AND 5),
  interview_difficulty  ENUM('Easy','Medium','Hard','Very Hard'),
  would_recommend       TINYINT(1),
  is_anonymous          TINYINT(1) DEFAULT 1,
  is_approved           TINYINT(1) DEFAULT 0,
  created_at            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(company_id),
  FOREIGN KEY (student_id) REFERENCES students(student_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS success_stories (
  story_id      INT PRIMARY KEY AUTO_INCREMENT,
  student_id    INT NOT NULL,
  company_id    INT NOT NULL,
  story_title   VARCHAR(255),
  story_content TEXT,
  package       DECIMAL(10,2),
  photo         VARCHAR(255),
  video_url     VARCHAR(255),
  is_featured   TINYINT(1) DEFAULT 0,
  is_approved   TINYINT(1) DEFAULT 0,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id),
  FOREIGN KEY (company_id) REFERENCES companies(company_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mentor_sessions (
  session_id       INT PRIMARY KEY AUTO_INCREMENT,
  mentor_id        INT NOT NULL,
  student_id       INT NOT NULL,
  session_type     ENUM('career_guidance','mock_interview','resume_review','technical','soft_skills') NOT NULL,
  scheduled_at     DATETIME NOT NULL,
  duration_minutes INT DEFAULT 60,
  meeting_link     VARCHAR(500),
  status           ENUM('scheduled','completed','cancelled','no_show') DEFAULT 'scheduled',
  student_rating   INT CHECK (student_rating BETWEEN 1 AND 5),
  mentor_notes     TEXT,
  student_feedback TEXT,
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (mentor_id)  REFERENCES alumni_mentors(mentor_id),
  FOREIGN KEY (student_id) REFERENCES students(student_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS peer_reviews (
  review_id             INT PRIMARY KEY AUTO_INCREMENT,
  reviewer_student_id   INT NOT NULL,
  reviewee_student_id   INT NOT NULL,
  review_type           ENUM('resume','project','mock_interview','presentation') NOT NULL,
  rating                INT CHECK (rating BETWEEN 1 AND 5),
  feedback              TEXT,
  is_anonymous          TINYINT(1) DEFAULT 0,
  created_at            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (reviewer_student_id) REFERENCES students(student_id),
  FOREIGN KEY (reviewee_student_id) REFERENCES students(student_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alumni_connections (
  connection_id     INT PRIMARY KEY AUTO_INCREMENT,
  mentor_id         INT NOT NULL,
  student_id        INT NOT NULL,
  connection_status ENUM('pending','connected','disconnected') DEFAULT 'pending',
  connected_at      DATETIME,
  UNIQUE KEY unique_connection (mentor_id, student_id),
  FOREIGN KEY (mentor_id)  REFERENCES alumni_mentors(mentor_id),
  FOREIGN KEY (student_id) REFERENCES students(student_id)
) ENGINE=InnoDB;

-- ═══════════════════════════════════════
-- CATEGORY 10: DOCUMENTS & SYSTEM (5 Tables)
-- ═══════════════════════════════════════

CREATE TABLE IF NOT EXISTS documents (
  document_id   INT PRIMARY KEY AUTO_INCREMENT,
  student_id    INT NOT NULL,
  document_type ENUM('resume','certificate','offer_letter','id_card','other'),
  document_path VARCHAR(255),
  file_name     VARCHAR(255),
  file_size     INT,
  uploaded_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS faq (
  faq_id        INT PRIMARY KEY AUTO_INCREMENT,
  question      TEXT NOT NULL,
  answer        TEXT NOT NULL,
  category      VARCHAR(100),
  display_order INT DEFAULT 0,
  is_active     TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS system_settings (
  setting_id    INT PRIMARY KEY AUTO_INCREMENT,
  setting_key   VARCHAR(100) UNIQUE NOT NULL,
  setting_value TEXT NOT NULL,
  setting_type  ENUM('text','number','boolean','json') DEFAULT 'text',
  description   VARCHAR(255),
  updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS otp_tokens (
  token_id   INT PRIMARY KEY AUTO_INCREMENT,
  email      VARCHAR(100) NOT NULL,
  otp_code   VARCHAR(10) NOT NULL,
  expires_at DATETIME NOT NULL,
  is_used    TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS email_queue (
  queue_id      INT PRIMARY KEY AUTO_INCREMENT,
  to_email      VARCHAR(100) NOT NULL,
  to_name       VARCHAR(100),
  subject       VARCHAR(255) NOT NULL,
  template      VARCHAR(100) NOT NULL,
  template_data JSON,
  attachment    VARCHAR(255),
  priority      INT DEFAULT 5,
  attempts      INT DEFAULT 0,
  status        ENUM('queued','sent','failed') DEFAULT 'queued',
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  sent_at       DATETIME
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- Default system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name',            'Smart Placement Portal',   'text',    'Website name'),
('college_name',         'Sri Venkateswara Engineering College', 'text', 'College full name'),
('college_address',      'Tirupati, Andhra Pradesh', 'text',    'College address'),
('college_lat',          '13.6288',                  'text',    'College latitude'),
('college_lng',          '79.4192',                  'text',    'College longitude'),
('session_timeout_mins', '30',                        'number',  'Auto logout after N minutes'),
('max_resume_size_mb',   '5',                         'number',  'Max resume upload size in MB'),
('email_notifications',  'true',                      'boolean', 'Toggle all email notifications'),
('waitlist_enabled',     'true',                      'boolean', 'Allow waitlist when job is full'),
('placement_year',       '2026',                      'number',  'Current placement batch year'),
('google_maps_key',      '',                          'text',    'Google Maps JavaScript API Key'),
('smtp_host',            'smtp.gmail.com',            'text',    'SMTP server host'),
('smtp_port',            '587',                       'number',  'SMTP port'),
('smtp_user',            '',                          'text',    'SMTP username/email'),
('smtp_pass',            '',                          'text',    'SMTP password'),
('smtp_from_name',       'Smart Placement Portal',   'text',    'From name in emails')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
