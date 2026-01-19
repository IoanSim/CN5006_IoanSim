# University Management System

Σύστημα διαχείρισης πανεπιστημίου με authentication και role-based access control.

## Χαρακτηριστικά

- **User Registration** με role validation (Student/Professor)
- **Login/Logout** με session management
- **Role-based Dashboard** με διαφορετικά menus ανά ρόλο
- **Landing Page** με hero section, programs και χάρτη επικοινωνίας (Leaflet)
- **Course Management**: Δημιουργία, επεξεργασία, διαγραφή μαθημάτων (Professors)
- **Enrollment System**: Εγγραφή φοιτητών σε μαθήματα
- **Assignment System**: Δημιουργία εργασιών με due dates και max points
- **Submission System**: Υποβολή εργασιών με κείμενο + προαιρετικό αρχείο (pdf, doc, docx, txt, zip, rar - max 10MB)
- **Grading System**: Βαθμολόγηση υποβολών από καθηγητές με feedback
- **Responsive Design** με burger menu για mobile
- **Modular Architecture** με reusable components
- **Security**: Password hashing, SQL injection protection, XSS protection

## Τεχνολογίες

- **Backend**: PHP 
- **Database**: MySQL 
- **Frontend**: HTML5, CSS3, JavaScript
- **Libraries**: Leaflet.js (για χάρτες)

## Δομή Project

prototype/
│
├── index.php                           # Root redirect to public/pages/index.php
├── README.md                           
│
├── config/                             
│   └── database.php                    
│
├── includes/                           # Reusable components & helper functions
│   ├── components/
│   │   ├── head.php                    
│   │   ├── navbar.php                  
│   │   └── footer.php                  
│   │
│   └── functions/
│       ├── auth.php                    
│       └── validation.php              
│
├── public/                             
│   │
│   ├── assets/                         
│   │   ├── css/
│   │   │   ├── global.css              
│   │   │   ├── index.css               
│   │   │   ├── login_register.css      
│   │   │   ├── dashboard.css           
│   │   │   ├── courses.css             
│   │   │   ├── course-details.css     
│   │   │   └── forms.css               
│   │   │
│   │   ├── images/
│   │   │   ├── university-logo.png     
│   │   │   └── university-banner.jpg   
│   │   │
│   │   └── js/
│   │       ├── navbar.js               
│   │       └── map.js                  
│   │
│   ├── pages/                          
│   │   ├── index.php                   
│   │   ├── login.php                   
│   │   ├── register.php                
│   │   ├── dashboard.php               
│   │   │
│   │   ├── student/                    
│   │   │   ├── courses.php             
│   │   │   ├── my-courses.php          
│   │   │   ├── course-details.php      
│   │   │   ├── assignments.php         
│   │   │   ├── submit-assignment.php   
│   │   │   ├── view-submission.php     
│   │   │   └── grades.php              
│   │   │
│   │   └── professor/                  
│   │       ├── courses.php             
│   │       ├── course-details.php      
│   │       ├── create-course.php       
│   │       ├── edit-course.php         
│   │       ├── assignments.php         
│   │       ├── assignment-details.php  
│   │       ├── create-assignment.php   
│   │       └── grade-submission.php    
│   │
│   └── handlers/                       
│       ├── login_process.php           
│       ├── register_process.php        
│       ├── logout.php                  
│       │
│       ├── student/                    
│       │   ├── enroll.php              
│       │   └── submit-assignment.php   
│       │
│       └── professor/                  
│           ├── create-course.php       
│           ├── edit-course.php         
│           ├── delete-course.php       
│           ├── create-assignment.php   
│           ├── delete-assignment.php   
│           └── grade-submission.php    
│
└── uploads/                            
    └── submissions/                    
        

---

DATABASE STRUCTURE (university_db):
├── roles                               # User roles (student, professor)
├── registration_codes                  # Registration codes per role
├── users                               # User accounts (username, email, hashed password, role_id)
├── courses                             # Courses (title, code, description, semester, professor_id)
├── enrollments                         # Student enrollments (student_id, course_id)
├── assignments                         # Course assignments (course_id, title, description, due_date, max_points)
└── submissions                         # Student submissions (assignment_id, student_id, text, file_path, grade)


## Δοκιμαστικοί Λογαριασμοί

### Registration Codes
- **Φοιτητής**: `STUD2025`
- **Καθηγητής**: `PROF2025`

### Έτοιμοι λογαριασμοί
- **Φοιτητής** : `stud@gmail.com / 123456`
- **Καθηξητής** : `prof@gmail.com / 123456`


## Features

### Authentication System
- Secure password hashing (bcrypt)
- Session-based authentication
- Role validation με registration codes
- Flash messages για errors/success
- Input validation & sanitization

### User Roles

#### Student
- Περιήγηση σε όλα τα διαθέσιμα μαθήματα
- Εγγραφή σε μαθήματα
- Προβολή των μαθημάτων στα οποία είναι εγγεγραμένος
- Προβολή εργασιών (pending & graded)
- Υποβολή εργασιών με κείμενο και προαιρετικό αρχείο
- Προβολή βαθμολογιών από καθηγητές
- Προβολή λεπτομερειών υποβολών

#### Professor
- Δημιουργία νέων μαθημάτων (title, code, description, semester)
- Επεξεργασία και διαγραφή δικών του μαθημάτων
- Προβολή λίστας εγγεγραμμένων φοιτητών ανά μάθημα
- Δημιουργία εργασιών για τα μαθήματά του
- Προβολή όλων των υποβολών φοιτητών
- Βαθμολόγηση υποβολών με grade
- Διαγραφή εργασιών (cascade delete υποβολών)


## Security Features

1. **Password Hashing**: Όλοι οι κωδικοί αποθηκεύονται με `password_hash()` (bcrypt) και ελέγχονται με `password_verify()`
2. **SQL Injection Protection**: Χρήση prepared statements με `mysqli` σε όλα τα queries
3. **XSS Protection**: Χρήση `htmlspecialchars()` και `escape()` σε όλα τα outputs
4. **Session Security**: 
   - Proper session management (start, unset, destroy)
   - Session cookie cleanup στο logout
   - Role-based access control με session validation
5. **Input Validation**: Server-side validation όλων των inputs (email, username, password, role, dates, etc.)
6. **Authorization Checks**:
   - Οι Καθηγητές μπορούν να επεξεργαστούν/διαγράψουν μόνο δικά τους courses/assignments
   - Οι μαθητές μπορούν να υποβάλουν εργασίες μόνο για μαθήματα στα οποία είναι εγγεγραμμένοι
   - Validation του `professor_id` και `student_id` σε κάθε action
7. **File Upload Security**:
   - Allowlist επιτρεπόμενων extensions (pdf, doc, docx, txt, zip, rar)
   - File size limit (max 10MB)
   - Filename sanitization (αφαίρεση ειδικών χαρακτήρων)
8. **Duplicate Prevention**: Φοιτητές δεν μπορούν να υποβάλουν την ίδια εργασία δύο φορές
9. **Due Date Validation**: Δεν επιτρέπονται υποβολές εργασιών μετά την προθεσμία (due date check)
10. **Registration Code System**: Εγγραφή μόνο με έγκυρο registration code ανά ρόλο (student/professor)


## Helper Functions

### Authentication (`includes/functions/auth.php`)
- `isLoggedIn()` - Ελέγχει εάν ο user είναι ήδη συνδεδεμένος
- `requireAuth()` - Απαιτεί ο χρήστης να είναι συνδεδεμένος (redirect σε login)
- `requireGuest()` - Απαιτεί ο χρήστης να μην είναι συνδεδεμένος (redirect σε dashboard)
- `getCurrentUser()` - Επιστρέφει τα δεδομένα του τρέχοντος συνδεδεμένου χρήστη (id, username, role, email)
- `hasRole($role)` - Ελέγχει αν ο συνδεδεμένος χρήστης έχει συγκεκριμένο ρόλο
- `isStudent()` / `isProfessor()` - Έλεγχος αν ο χρήστης έχει ρόλο φοιτητή / καθηγητή
- `requireStudent()` - Απαιτεί ρόλο φοιτητή (redirect σε dashboard αν δεν είναι)
- `requireProfessor()` - Απαιτεί ρόλο καθηγητή (redirect σε dashboard αν δεν είναι)
- `logout()` - Καταστρέφει το session και redirect σε login

### Validation (`includes/functions/validation.php`)
- `validateEmail($email)` - Έλεγχος εγκυρότητας email (FILTER_VALIDATE_EMAIL)
- `validatePassword($password, $min_length = 6)` - Έλεγχος ελάχιστου μήκους κωδικού
- `validateUsername($username)` - Έλεγχος username (3-20 chars, γράμματα/αριθμοί/underscore)
- `passwordsMatch($password, $confirm_password)` - Έλεγχος ταυτότητας κωδικών
- `isRequired($value)` - Έλεγχος αν το πεδίο έχει τιμή
- `sanitizeInput($data)` - Καθαρισμός input από HTML tags και whitespace
- `escape($string)` - Output escaping για αποφυγή XSS (htmlspecialchars)
- `redirect($page)` - Redirect σε άλλη σελίδα
- `setFlash($key, $message)` - Αποθήκευση flash message στο session
- `getFlash($key)` - Ανάκτηση και διαγραφή flash message από session


