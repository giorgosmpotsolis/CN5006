# Δημοτική Βιβλιοθήκη Δήμου Αθηναίων — Διαδικτυακή Εφαρμογή (CN5006 — Μέρος Α’)

**Μάθημα:** Web & Mobile Applications Development (CN5006)  
**Ακαδημαϊκό Έτος:** 2025 – 2026  
**Φοιτητής:** Γιώργος Μποτσόλης (`3233730`)  
**Υπεύθυνος Καθηγητής:** Παναγιώτης Κοσμίδης  

---

## Περιγραφή Έργου (Μέρος Α’)

Η παρούσα εργασία αποτελεί το **Μέρος Α’** της διαδικτυακής εφαρμογής για το σύστημα διαχείρισης της **Δημοτικής Βιβλιοθήκης Δήμου Αθηναίων**. Υλοποιήθηκε με **HTML5, CSS3, JavaScript (Leaflet.js), PHP 8 (PDO)** και **MySQL / MariaDB**, θέτοντας τα θεμέλια του συστήματος χρηστών, της ασφάλειας, του Role-Based Access Control (RBAC) και της σχεσιακής βάσης δεδομένων για τις λειτουργίες του Β’ Μέρους.

## Υλοποιημένες Λειτουργίες

- **Δημόσια Αρχική Σελίδα (`prototype/index.php`):**
  - Πληροφορίες βιβλιοθήκης, φωτογραφικό υλικό, ωράριο λειτουργίας και στοιχεία επικοινωνίας.
  - Διαδραστικός χάρτης **Leaflet.js** με marker και popup στην τοποθεσία της βιβλιοθήκης (`37.9818° N, 23.7324° E`).
  - Πλήρως **responsive UI** (Desktop / Tablet / Mobile) και **δίγλωσση υποστήριξη (Ελληνικά / Αγγλικά)** μέσω της κλάσης `Translator`.
- **Εγγραφή Χρήστη (`prototype/register.php`):**
  - Διπλός έλεγχος εγκυρότητας πεδίων σε browser (**JavaScript** — `js/app.js`) και server (**PHP** — `Auth::register()`).
  - Έλεγχος μοναδικών, χρονικά περιορισμένων **κωδικών εγγραφής μίας χρήσης** από τον πίνακα `registration_codes` εντός συναλλαγής βάσης δεδομένων (`beginTransaction()` / `commit()`), με αυτόματη ενημέρωση `used = 1`.
  - Ασφαλής αποθήκευση κωδικών πρόσβασης με **`password_hash(..., PASSWORD_DEFAULT)`** (bcrypt + τυχαίο salt) και ποτέ σε απλό κείμενο.
- **Σύνδεση, Sessions & Αποσύνδεση (`prototype/login.php`, `prototype/logout.php`):**
  - Επαλήθευση διαπιστευτηρίων με **`password_verify()`** και PDO prepared statements κατά του SQL Injection.
  - Δημιουργία ασφαλούς PHP session (`session_regenerate_id(true)`, `cookie_httponly`, `SameSite=Lax`) με `user_id`, `username` και `role_id`.
  - Πλήρης καταστροφή συνεδρίας και session cookie κατά την αποσύνδεση (`Auth::logout()`).
- **Κοινό Dashboard & Έλεγχος Ρόλων — RBAC (`prototype/dashboard.php`):**
  - Προστασία από μη συνδεδεμένους χρήστες (`Auth::requireLogin()`).
  - Διαφορετικό μενού με σελίδες-placeholders (για το Β’ Μέρος) ανάλογα με τον ρόλο (**Μέλος** / **Βιβλιοθηκονόμος**) μέσω της κλάσης `DashboardView`.
  - Απόρριψη μη εξουσιοδοτημένης πρόσβασης σε σελίδα άλλου ρόλου με κωδικό `HTTP 403` και μήνυμα **«Forbidden Action»**.
- **Σχεδιασμός Βάσης Δεδομένων (`prototype/database/municipal_library.sql`):**
  - Πλήρες σχεσιακό σχήμα 6 πινάκων (`roles`, `registration_codes`, `users`, `books`, `reservations`, `loans`) με πρωτεύοντα και ξένα κλειδιά (InnoDB, `utf8mb4`).

## Δομή Φακέλων

```text
prototype/
├── index.php                  # Δημόσια αρχική σελίδα & χάρτης Leaflet.js
├── register.php               # Φόρμα εγγραφής χρήστη
├── login.php                  # Φόρμα σύνδεσης χρήστη
├── logout.php                 # Αποσύνδεση & καταστροφή session
├── dashboard.php              # Κοινό προστατευμένο dashboard (RBAC)
├── config/
│   └── config.php             # Ρυθμίσεις ΒΔ, ρόλων & session
├── classes/
│   ├── Database.php           # Σύνδεση PDO (MySQL / MariaDB)
│   ├── Auth.php               # Εγγραφή, σύνδεση, sessions & RBAC
│   ├── DashboardView.php      # Μενού ρόλων & έλεγχος πρόσβασης
│   └── Translator.php         # Δίγλωσση υποστήριξη (EL / EN)
├── includes/
│   ├── header.php             # Κοινό header & μενού πλοήγησης
│   └── footer.php             # Κοινό footer & φόρτωση JS
├── lang/
│   ├── el.php                 # Ελληνικό λεξικό
│   └── en.php                 # Αγγλικό λεξικό
├── css/
│   └── style.css              # Responsive stylesheet
├── js/
│   └── app.js                 # Χάρτης Leaflet.js & client-side validation
├── pictures/                  # Λογότυπο & φωτογραφίες βιβλιοθήκης
└── database/
    └── municipal_library.sql  # Export βάσης δεδομένων
```

## Οδηγίες Τοπικής Εκτέλεσης (ServBay / XAMPP)

1. Ορίστε ως root directory του PHP server τον φάκελο `prototype/`.
2. Εισάγετε το αρχείο `prototype/database/municipal_library.sql` στη MySQL / MariaDB (μέσω phpMyAdmin).
3. Ελέγξτε τα στοιχεία σύνδεσης στο `prototype/config/config.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. Διαθέσιμοι μοναδικοί κωδικοί εγγραφής (μίας χρήσης) στον πίνακα `registration_codes`:
   - **Μέλη (`role_id = 1`):** `ATH-MEM-101`, `ATH-MEM-102`, `ATH-MEM-103`
   - **Βιβλιοθηκονόμοι (`role_id = 2`):** `ATH-LIB-201`, `ATH-LIB-202`, `ATH-LIB-203`
