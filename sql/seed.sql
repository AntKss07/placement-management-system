-- ═══════════════════════════════════════════════════════════════
-- SEED DATA — Placement Management System
-- Run AFTER sql/schema.sql  |  Database: placement_db
-- All passwords = Admin@123 (bcrypt cost 12)
-- ═══════════════════════════════════════════════════════════════

USE placement_db;
SET FOREIGN_KEY_CHECKS = 0;

-- ─── System Settings (top-up only) ───────────────────────────
INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('smtp_from_name', 'Smart Placement Portal', 'text', 'From name in emails');

-- ─── Admin ────────────────────────────────────────────────────
-- Schema columns: admin_id, username, password, email, full_name, profile_photo, last_login, created_at
INSERT IGNORE INTO admin (username, email, password, full_name) VALUES
('admin', 'admin@placement.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', 'Super Admin');

-- ─── Placement Officers ───────────────────────────────────────
-- Schema columns: officer_id, name, email, password, phone, department, photo, status, created_at
INSERT IGNORE INTO placement_officers (name, email, password, phone, department) VALUES
('Dr. Ramesh Kumar',  'officer.cse@placement.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9876500001', 'CSE'),
('Ms. Priya Devi',    'officer.ece@placement.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9876500002', 'ECE'),
('Mr. Arjun Singh',   'officer.all@placement.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9876500003', 'ALL');

-- ─── Companies ────────────────────────────────────────────────
-- Schema columns: company_id, name, logo, industry, description, address, city, state,
--                 latitude, longitude, map_url, website, hr_name, hr_email, hr_password,
--                 hr_phone, founded_year, employee_count, status, created_at, updated_at
INSERT IGNORE INTO companies (name, industry, description, city, state, website, hr_name, hr_email, hr_password, hr_phone, founded_year, employee_count, status) VALUES
('TechSoft Solutions',   'IT Services',     'Leading IT company specializing in enterprise software.', 'Chennai',   'Tamil Nadu',  'https://techsoft.example.com',  'Sriram Iyer',   'hr@techsoft.com',   '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9900100001', 2005, '500-1000', 'active'),
('InnovateTech Pvt Ltd', 'Product',         'SaaS product company building next-gen tools.',          'Bangalore', 'Karnataka',   'https://innovate.example.com',  'Kavya Menon',   'hr@innovate.com',   '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9900100002', 2015, '100-500',  'active'),
('DataPulse Analytics',  'Data & AI',       'AI/ML company working on cutting-edge analytics.',       'Hyderabad', 'Telangana',   'https://datapulse.example.com', 'Rahul Kumar',   'hr@datapulse.com',  '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9900100003', 2018, '50-100',   'active'),
('CloudNine Systems',    'Cloud Computing', 'Cloud infrastructure and DevOps services company.',      'Pune',      'Maharashtra', 'https://cloudnine.example.com', 'Neha Sharma',   'hr@cloudnine.com',  '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9900100004', 2010, '200-500',  'active'),
('Finova Technologies',  'FinTech',         'Digital Banking and Payments platform.',                 'Mumbai',    'Maharashtra', 'https://finova.example.com',    'Aditya Joshi',  'hr@finova.com',     '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9900100005', 2012, '100-200',  'active');

-- ─── Company Eligibility Criteria ─────────────────────────────
-- Schema columns: eligibility_id, company_id, min_10th, min_12th, min_cgpa, max_arrears,
--                 allowed_departments, min_age, max_age, gap_years_allowed, other_requirements
INSERT IGNORE INTO company_eligibility (company_id, min_10th, min_12th, min_cgpa, max_arrears, allowed_departments) VALUES
(1, 60.0, 60.0, 6.5, 0, '["CSE","IT","ECE","AIDS","AIML"]'),
(2, 70.0, 70.0, 7.5, 0, '["CSE","IT","AIDS","AIML"]'),
(3, 65.0, 65.0, 7.0, 0, '["CSE","IT","ECE","AIDS","AIML"]'),
(4, 60.0, 60.0, 6.0, 1, '["CSE","IT","ECE","EEE"]'),
(5, 65.0, 65.0, 7.0, 0, '["CSE","IT","AIDS","AIML"]');

-- ─── Job Postings ─────────────────────────────────────────────
-- Schema columns: job_id, company_id, job_title, job_description, job_type,
--                 total_vacancies, filled_positions, remaining_vacancies,
--                 package_ctc, package_min, package_max, location, required_skills,
--                 application_deadline, is_featured, status
INSERT IGNORE INTO job_postings (company_id, job_title, job_description, job_type, total_vacancies, filled_positions, remaining_vacancies, package_ctc, package_min, package_max, location, required_skills, application_deadline, is_featured, status) VALUES
(1, 'Software Engineer',       'Build and maintain enterprise PHP/Java applications.',   'Full-time', 10, 0, 10, '6 LPA',  500000,  700000, 'Chennai',   '["PHP","Java","MySQL","Git","REST API"]',               DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1, 'open'),
(1, 'Frontend Developer',      'React.js developer for client-facing web apps.',         'Full-time',  5, 0,  5, '5 LPA',  400000,  600000, 'Chennai',   '["React","JavaScript","HTML","CSS","Bootstrap"]',      DATE_ADD(CURDATE(), INTERVAL 25 DAY), 0, 'open'),
(2, 'Full Stack Developer',    'Python + React developer for SaaS platform.',            'Full-time',  8, 0,  8, '8 LPA',  700000,  900000, 'Bangalore', '["Python","React","Django","PostgreSQL","Docker"]',    DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1, 'open'),
(3, 'Data Analyst',            'Analyze large datasets and build dashboards.',           'Full-time',  6, 0,  6, '7 LPA',  600000,  800000, 'Hyderabad', '["Python","SQL","Tableau","Machine Learning","Excel"]', DATE_ADD(CURDATE(), INTERVAL 15 DAY), 1, 'open'),
(4, 'DevOps Engineer',         'Manage CI/CD pipelines and cloud infrastructure.',       'Full-time',  4, 0,  4, '9 LPA',  800000, 1100000, 'Pune',     '["Docker","Kubernetes","AWS","Linux","Terraform"]',    DATE_ADD(CURDATE(), INTERVAL 28 DAY), 0, 'open'),
(5, 'Backend Developer (PHP)', 'Develop payment gateway integrations using PHP Laravel.','Full-time',  7, 0,  7, '6.5 LPA',550000,  750000, 'Mumbai',    '["PHP","Laravel","MySQL","REST API","Redis"]',         DATE_ADD(CURDATE(), INTERVAL 22 DAY), 0, 'open'),
(2, 'AI/ML Engineer',          'Train and deploy ML models for recommendation system.', 'Full-time',  3, 0,  3, '12 LPA',1000000, 1400000, 'Bangalore', '["Python","TensorFlow","PyTorch","SQL","Docker"]',     DATE_ADD(CURDATE(), INTERVAL 18 DAY), 1, 'open');

-- ─── Students ─────────────────────────────────────────────────
-- Schema columns: student_id, roll_no, name, email, password, phone, dob, gender,
--                 department, tenth_percentage, twelfth_percentage, cgpa,
--                 current_arrears, history_of_arrears, gap_years, photo, resume_path,
--                 github_url, linkedin_url, portfolio_url, address, city, state,
--                 is_placed, status, profile_completion, verification_status,
--                 total_xp, level_name
INSERT IGNORE INTO students (roll_no, name, email, password, phone, dob, gender, department, tenth_percentage, twelfth_percentage, cgpa, current_arrears, history_of_arrears, linkedin_url, github_url, profile_completion, status, verification_status) VALUES
('CSE001', 'Arjun Venkataraman',  'arjun@student.com',   '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9800200001', '2002-03-15', 'Male',   'CSE',  88.0, 86.0, 8.5, 0, 0, 'https://linkedin.com/in/arjun',  'https://github.com/arjun',  75, 'active', 'verified'),
('CSE002', 'Priya Krishnaswamy',  'priya@student.com',   '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9800200002', '2002-05-20', 'Female', 'CSE',  92.0, 90.0, 9.1, 0, 0, 'https://linkedin.com/in/priya', 'https://github.com/priya',  85, 'active', 'verified'),
('ECE003', 'Karthik Subramaniam', 'karthik@student.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9800200003', '2002-07-10', 'Male',   'ECE',  75.0, 78.0, 7.2, 1, 1, NULL,                            NULL,                        50, 'active', 'pending'),
('IT004',  'Divya Ramanathan',    'divya@student.com',   '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9800200004', '2002-09-25', 'Female', 'IT',   83.0, 81.0, 8.0, 0, 0, 'https://linkedin.com/in/divya', NULL,                        65, 'active', 'verified'),
('AIDS005','Rohit Chandran',      'rohit@student.com',   '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', '9800200005', '2001-12-05', 'Male',   'AIDS', 90.0, 88.0, 8.8, 0, 0, 'https://linkedin.com/in/rohit', 'https://github.com/rohit',  80, 'active', 'verified');

-- ─── Student Skills ───────────────────────────────────────────
-- Schema columns: skill_id, student_id, skill_name, proficiency_level
INSERT IGNORE INTO student_skills (student_id, skill_name, proficiency_level) VALUES
(1,'PHP','Advanced'),(1,'MySQL','Advanced'),(1,'JavaScript','Intermediate'),(1,'HTML','Advanced'),(1,'CSS','Intermediate'),(1,'React','Beginner'),
(2,'Python','Advanced'),(2,'Django','Advanced'),(2,'React','Intermediate'),(2,'JavaScript','Intermediate'),(2,'Machine Learning','Intermediate'),(2,'SQL','Advanced'),
(3,'C','Intermediate'),(3,'Embedded C','Intermediate'),(3,'MATLAB','Beginner'),(3,'Python','Beginner'),
(4,'Java','Advanced'),(4,'Spring Boot','Intermediate'),(4,'MySQL','Intermediate'),(4,'HTML','Intermediate'),(4,'CSS','Beginner'),
(5,'Python','Advanced'),(5,'TensorFlow','Advanced'),(5,'SQL','Intermediate'),(5,'Machine Learning','Advanced'),(5,'Docker','Intermediate'),(5,'JavaScript','Beginner');

-- ─── Student Projects ─────────────────────────────────────────
-- Schema columns: project_id, student_id, project_title, description, tech_stack, github_link, live_link, start_date, end_date
INSERT IGNORE INTO student_projects (student_id, project_title, description, tech_stack, github_link) VALUES
(1, 'E-Commerce Platform',         'Full-stack shopping platform with payment integration',    'PHP, MySQL, Bootstrap, Stripe',     'https://github.com/arjun/ecom'),
(2, 'AI Resume Analyser',          'ML-based resume scoring and feedback tool',                'Python, FastAPI, spaCy, React',     'https://github.com/priya/resume-ai'),
(5, 'Movie Recommendation System', 'Collaborative filtering recommendation engine',            'Python, TensorFlow, Flask, SQLite', 'https://github.com/rohit/movie-rec');

-- ─── Student Certificates ─────────────────────────────────────
-- Schema columns: cert_id, student_id, cert_title, issuing_org, issue_date, cert_file, cert_url
INSERT IGNORE INTO student_certificates (student_id, cert_title, issuing_org, issue_date) VALUES
(1, 'PHP Developer Certification',        'Zend Technologies',           '2024-01-15'),
(2, 'AWS Cloud Practitioner',             'Amazon Web Services',         '2024-03-20'),
(5, 'Deep Learning Specialization',       'Coursera / deeplearning.ai',  '2024-02-10');

-- ─── Alumni Mentors ───────────────────────────────────────────
-- Schema columns: mentor_id, student_id, name, email, password, company, job_role,
--                 graduation_year, expertise, availability, bio, photo, linkedin_url,
--                 is_verified, rating, created_at
INSERT IGNORE INTO alumni_mentors (name, email, password, company, job_role, graduation_year, bio, is_verified) VALUES
('Suresh Annamalai',  'suresh@mentor.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', 'Google India', 'Senior Software Engineer', 2017, 'IIT Madras alumnus working at Google India.', 1),
('Meena Viswanathan', 'meena@mentor.com',  '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', 'Microsoft',    'Data Scientist',           2019, 'Works on Azure ML Platform at Microsoft.',   1);

-- ─── Industry Experts ─────────────────────────────────────────
-- Schema columns: expert_id, name, email, password, company, designation, domain,
--                 expertise_areas, bio, photo, linkedin_url, is_verified, created_at
INSERT IGNORE INTO industry_experts (name, email, password, company, designation, domain, bio, is_verified) VALUES
('Dr. K. Balaji',  'balaji@expert.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', 'IIT Chennai',  'Professor & AI Researcher', 'Artificial Intelligence', 'AI/ML researcher with 15+ publications.',      1),
('Ms. Nithya Raj', 'nithya@expert.com', '$2y$12$Lpni8b3c3g4QCXlx60XN5.6YBxWGpvnfxR/4b3qT.m1cJKHKnmq0C', 'Infosys BPM',  'Senior HR Consultant',      'HR & Soft Skills',        'HR professional with 12 years experience.',    1);

-- ─── Announcements ────────────────────────────────────────────
-- Schema columns: announcement_id, title, content, target_audience, target_department,
--                 priority, created_by, expires_at, created_at
-- created_by references admin_id = 1
INSERT IGNORE INTO announcements (title, content, target_audience, priority, created_by) VALUES
('Campus Placement Drive — TechSoft Solutions',
 'TechSoft Solutions will be conducting campus placements. Eligible students: CGPA ≥ 6.5, No active arrears.',
 'all', 'urgent', 1),
('Assessment Portal Now Live!',
 'The skill assessment module is now open. Attempt PHP, Python, Java and other tests to earn XP and unlock badges!',
 'students', 'high', 1),
('Welcome to the New Placement Portal',
 'Welcome to the Smart Placement Management System. Please complete your profile and upload your resume to get started.',
 'all', 'normal', 1);

-- ─── Sample Applications ──────────────────────────────────────
-- Schema columns: application_id, job_id, student_id, company_id, cover_letter,
--                 resume_path, application_status, applied_at, updated_at
INSERT IGNORE INTO applications (job_id, student_id, company_id, resume_path, application_status, applied_at) VALUES
(1, 1, 1, 'uploads/resumes/sample_resume.pdf', 'Shortlisted',  DATE_SUB(NOW(), INTERVAL 10 DAY)),
(3, 2, 2, 'uploads/resumes/sample_resume.pdf', 'Under Review', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(4, 5, 3, 'uploads/resumes/sample_resume.pdf', 'Applied',      DATE_SUB(NOW(), INTERVAL 3 DAY));

-- ─── Student Achievements (Badges) ───────────────────────────
-- Schema columns: achievement_id, student_id, badge_name, badge_description,
--                 badge_icon, badge_tier, xp_awarded, earned_at
INSERT IGNORE INTO student_achievements (student_id, badge_name, badge_description, badge_icon, badge_tier, xp_awarded) VALUES
(1, 'Early Bird',    'Applied for your first job!',    'bi bi-alarm',              'Bronze',  50),
(1, 'Resume Ready',  'Uploaded your resume',           'bi bi-file-earmark-person','Bronze',  30),
(2, 'Early Bird',    'Applied for your first job!',    'bi bi-alarm',              'Bronze',  50),
(2, 'Profile Complete', '80%+ profile completion',     'bi bi-person-check',       'Silver', 100),
(5, 'Early Bird',    'Applied for your first job!',    'bi bi-alarm',              'Bronze',  50);

-- ─── Assessment Questions ─────────────────────────────────────
-- Schema columns: question_id, skill_category, question_text, option_a, option_b,
--                 option_c, option_d, correct_option, difficulty, explanation
-- NOTE: schema uses 'difficulty' ENUM('Easy','Medium','Hard') — NOT 'difficulty_level'
INSERT IGNORE INTO assessment_questions (skill_category, question_text, option_a, option_b, option_c, option_d, correct_option, difficulty, explanation) VALUES
('PHP',    'What does PHP stand for?',                         'Preprocessed Hypertext',     'PHP: Hypertext Preprocessor', 'Personal Home Page',        'Publicly Hypertext Processor', 'B', 'Easy',   'PHP is a recursive acronym for PHP: Hypertext Preprocessor.'),
('PHP',    'Which super-global holds POST data?',              '$_GET',                      '$_REQUEST',                   '$_POST',                    '$_SERVER',                     'C', 'Easy',   '$_POST holds form POST data.'),
('PHP',    'Which function hashes passwords securely?',        'md5()',                       'sha256()',                    'password_hash()',            'crypt()',                       'C', 'Medium', 'password_hash() with PASSWORD_BCRYPT is recommended.'),
('PHP',    'Which PHP version introduced union types?',        'PHP 7.0',                    'PHP 7.4',                     'PHP 8.0',                   'PHP 8.1',                      'C', 'Medium', 'Union types (int|string) were introduced in PHP 8.0.'),
('PHP',    'What is the output of var_dump(0 == "foo")?',       'bool(true)',                 'bool(false)',                 'int(0)',                     'Error',                        'B', 'Hard',   'In PHP 8, comparing 0 == non-numeric string returns false.'),
('Python', 'What is the result of 3**2 in Python?',            '6',                          '9',                           '8',                          '27',                           'B', 'Easy',   '** is the exponentiation operator.'),
('Python', 'Which method adds items to a list?',               'add()',                       'append()',                    'insert()',                   'push()',                        'B', 'Easy',   'list.append() adds an element to the end.'),
('Python', 'What is a lambda function?',                       'A recursive function',       'An anonymous function',       'A built-in function',        'A class method',               'B', 'Medium', 'Lambda creates anonymous single-expression functions.'),
('Python', 'Which keyword creates a generator?',               'return',                     'async',                       'yield',                      'await',                        'C', 'Medium', 'yield is used to create generator functions.'),
('SQL',    'Which clause filters rows?',                       'GROUP BY',                   'ORDER BY',                    'WHERE',                      'HAVING',                       'C', 'Easy',   'WHERE filters rows before grouping.'),
('SQL',    'What does INNER JOIN return?',                     'All rows from both tables',  'Matching rows in both tables','All left table rows',        'NULL rows only',               'B', 'Easy',   'INNER JOIN returns rows that exist in both tables.'),
('SQL',    'Which clause filters GROUPED results?',            'WHERE',                      'ORDER BY',                    'HAVING',                     'GROUP BY',                     'C', 'Medium', 'HAVING filters after GROUP BY; WHERE filters before.'),
('Java',   'What is the output of System.out.println(10/3)?',  '3.33',                       '3',                           '3.0',                        'Error',                        'B', 'Easy',   'Integer division truncates decimals in Java.'),
('Java',   'Which keyword prevents inheritance?',              'static',                     'abstract',                    'final',                      'private',                      'C', 'Easy',   'A final class cannot be subclassed.'),
('Java',   'What interface enables forEach on a collection?',  'Serializable',               'Comparable',                  'Iterable',                   'Cloneable',                    'C', 'Medium', 'Iterable provides the iterator() method and enables enhanced for-loops.');

-- ─── FAQ ──────────────────────────────────────────────────────
-- Schema columns: faq_id, question, answer, category, display_order, is_active
INSERT IGNORE INTO faq (question, answer, display_order) VALUES
('When does the placement drive begin?',      'Typically in October–November of final year. Watch announcements.', 1),
('What CGPA is required for most companies?', 'Most companies require a minimum CGPA of 6.5. Check individual company eligibility.', 2),
('Can I apply if I have arrears?',            'Depends on the company. Many companies allow 0 arrears; some allow 1 current arrear. Check criteria.', 3),
('How do I prepare for technical interviews?','Use the Interview Prep section, practice DSA, and review community interview experiences.', 4),
('Can I apply to multiple companies?',        'Yes, unless a company has an exclusivity clause after you receive an offer.', 5);

SET FOREIGN_KEY_CHECKS = 1;
