# PROJECT DOCUMENTATION - KIND STEP

This documentation details the architecture, dependency profile, database structure, security baseline, and operation guidelines for **Kind Step**, a comprehensive therapist-supervised platform designed to support kids suffering from ADHD and OCD.

---

## PHASE 1: Project Discovery

### Project Information
*   **Project Name:** Kind Step
*   **Project Purpose:** An interactive, therapist-guided application designed to manage and mitigate ADHD and OCD symptoms in children.
*   **Main Business Goal:** To bridge the gap between clinical diagnoses and day-to-day coping strategies through engaging activities, gamified tasks, and direct therapist monitoring.
*   **Target Users:**
    *   **Children:** Undergo therapy plans via structured games, video resources, and quizzes to earn points and rewards.
    *   **Parents:** Register and manage their children, check performance diagnostics, pay subscription fees, and coordinate therapist access.
    *   **Doctors/Therapists:** Create and monitor treatment plans, design clinical quizzes, approve patient profiles, and view detailed progress logs.
    *   **Admins:** Oversee user registrations, approve pending doctors, manage global reward/activity systems, audit manual payments, and configure system variables.

### User Roles & System Workflow
1.  **Onboarding & Registration:** 
    *   Public users register, select a role (Parent or Doctor).
    *   Doctors submit proof of qualification and bio for Admin approval.
    *   Parents register, add children, select conditions (ADHD/OCD/Both), and assign/reassign doctors.
2.  **Clinical Supervision:**
    *   Doctors review and approve child profiles, then draft tailored Treatment Plans consisting of Quizzes, Games, and Videos.
3.  **Active Engagement:**
    *   Children authenticate via a dedicated simplified login (pin/password) and access their dashboard.
    *   Subscribed children run assigned exercises to earn points.
4.  **Reward & Report Loop:**
    *   Children redeem earned points for parent/admin-defined rewards.
    *   The system records complete activity logs (success rates, duration, answers), rendering diagnostic charts for parents and doctors.

---

## Technology Stack

*   **Frontend Engine:** Blade Templates, JavaScript (Vanilla ES6), TailwindCSS (Utility Styling), Alpine.js / Livewire (dynamic UI behaviors, built-on Laravel Breeze skeleton).
*   **Asset Bundler:** Vite (using `vite.config.js` and `postcss.config.js`).
*   **Backend Framework:** Laravel 12.0 (PHP ^8.2).
*   **Database & Migration:** MySQL / MariaDB engine using Eloquent ORM and standard Laravel migrations.
*   **Authentication & Billing System:**
    *   Role-based session authentication with Google OAuth integration (Laravel Socialite).
    *   Billing powered by Laravel Cashier for payment management.
*   **Integrations:** 
    *   **Google Login:** Allows parents and doctors to authenticate effortlessly.
    *   **Stripe / Cashier:** Subscriptions and payment tracking.
    *   **SMTP Service:** Secure notifications for pending requests and treatment updates.

---

## PHASE 2: Dependency Analysis

The following table highlights the critical composer dependencies of **Kind Step**:

| Package Name | Version | Purpose | Usage Domain | Criticality Level |
| :--- | :--- | :--- | :--- | :--- |
| `php` | `^8.2` | Core Language Engine | Application-wide execution | Blocked Core |
| `laravel/framework` | `^12.0` | Backend Core | MVC Routing, Eloquent, Middlewares | Blocked Core |
| `laravel/cashier` | `^16.2` | Subscription Billing | Payment handling and access renewal | High |
| `laravel/socialite` | `^5.24` | Social Login provider | Google authentication endpoint | Medium |
| `laravel/tinker` | `^2.10.1` | Interactive Shell Console | CLI testing and developer operations | Low |
| `laravel/breeze` | `^2.3` | Authentication scaffold | Frontend routes, views, components | Core |
| `barryvdh/laravel-ide-helper`| `^3.7` | IDE Code Autocompletion | Development helper | Development Only |

---

## PHASE 3: Folder Structure Analysis

```
Kind-Step/
├── app/
│   ├── Http/
│   │   ├── Controllers/   # Request orchestration, logic distribution
│   │   └── Middleware/    # Role routing security layer
│   └── Models/            # Database representation & relations
├── bootstrap/             # App initialization & cache loaders
├── config/                # Service configurations (mail, database, cashier, socialite)
├── database/
│   ├── factories/         # Mock data blueprints
│   ├── migrations/        # Automated schema migration history
│   └── seeders/           # System default data populators
├── public/                # Document root (Vite compiles assets here)
├── resources/
│   ├── css/               # Tailwind stylesheets
│   ├── js/                # Scripts & dynamic client handlers
│   └── views/             # Blade template compilation layout
├── routes/
│   ├── auth.php           # Guest authentication routes
│   ├── console.php        # Artisan terminal command specifications
│   └── web.php            # Dashboard, doctor, child, and admin routes
└── storage/               # Application-generated log storage, reports
```

---

## PHASE 4: Code Architecture Analysis

The diagram below represents the core authentication, validation, and dashboard routing logic within **Kind Step**:

```mermaid
graph TD
    A[Visitor] -->|Access /| B(Welcome Blade Page)
    A -->|Access /select-role| C{Select Profile Role}
    C -->|Parent| D[Parent Onboarding Form]
    C -->|Doctor| E[Doctor Professional Form]
    
    A -->|Access /login or Google Login| F{Role Check Middleware}
    F -->|admin| G[Admin Dashboard Route]
    F -->|doctor| H[Doctor Dashboard Route]
    F -->|parent| I[Parent Dashboard Route]
    
    A -->|Child Login| J[Child Dashboard Route]
```

### Data Flow for Activity Log & Rewards:
```mermaid
sequenceDiagram
    participant C as Child User
    participant G as Game/Quiz Interface
    participant DB as Database
    participant P as Parent
    
    C->>G: Performs and Finishes Activity
    G->>DB: Stores ActivityLog (Points, Duration, Details)
    DB->>DB: Increments Child.points attribute
    C->>DB: Requests Reward Redemption
    DB->>DB: Subtracts Child.points & creates ChildReward record
    P->>DB: Views Child Progress Logs and approves Reward delivery
```

---

## PHASE 5: Database Analysis

### Schema Design & ERD Relationships
```mermaid
erDiagram
    USERS ||--o| DOCTOR_PROFILES : "extends"
    USERS ||--o{ CHILDREN : "manages as Parent"
    USERS ||--o{ CHILDREN : "supervises as Doctor"
    CHILDREN ||--o{ ACTIVITY_LOGS : "records"
    CHILDREN ||--o{ CHILD_REWARDS : "redeems"
    CHILDREN ||--o| TREATMENT_PLANS : "assigned"
    CHILDREN ||--o{ CHILD_QUIZ_SUBMISSIONS : "submits"
    QUIZZES ||--o{ QUIZ_QUESTIONS : "contains"
    QUIZZES ||--o{ CHILD_QUIZ_SUBMISSIONS : "receives"
    ACTIVITIES ||--o{ ACTIVITY_LOGS : "linked"
    PAYMENTS ||--o| USERS : "tracks subscriptions"
```

### Core Database Tables:
*   **`users`**: Stashes general accounts. Fields: `id`, `name`, `email`, `role` (`admin`, `doctor`, `parent`), `status` (`pending`, `active`, `suspended`), `phone`, `address`, `google_id`.
*   **`doctor_profiles`**: Linked to `users`. Fields: `specialization`, `experience_years`, `price`, `qualification_proof`, `is_verified`.
*   **`children`**: Linked to Parent and Doctor. Fields: `name`, `username`, `password`, `condition` (`ADHD`, `OCD`, `Both`), `points`, `birth_date`, `is_approved_by_doctor`, `payment_status` (`unpaid`, `paid`, `trial`), `access_expiry`.
*   **`activities`**: Available therapy tasks. Fields: `type` (`game`, `video`, `quiz`), `title`, `points_reward`, `condition_focus`.
*   **`activity_logs`**: Traces performance. Fields: `child_id`, `activity_id`, `points_earned`, `duration_seconds`, `details` (JSON results).

---

## PHASE 6: API Documentation Reference

The route architecture is categorized by role access rules:

### 1. Guest & Core Authentication
*   **`GET /select-role`** (Show selection panel).
*   **`POST /select-role`** (Stores temporary onboarding information).
*   **`GET /auth/google`** (Redirects client to Google OAuth sign-in screen).
*   **`GET /auth/google/callback`** (Process Google token payload, registers or updates matching User profile).
*   **`POST /child/login`** (Permits simplified password access for child dashboards).

### 2. Admin APIs (`/admin/*`)
*   **`PATCH /admin/users/{id}`** (Modifies profile statuses or updates verification markers).
*   **`POST /admin/doctors/{id}/approve`** (Activates Doctor role status).
*   **`POST /admin/payments/{id}/approve`** (Manually marks child subscription status as active).

### 3. Doctor APIs (`/doctor/*`)
*   **`POST /doctor/patients/{id}/treatment-plan`** (Creates/Updates the clinical TreatmentPlan configuration).
*   **`POST /doctor/quizzes`** (Creates dynamic quizzes containing question schemas).
*   **`POST /doctor/quizzes/{quiz}/questions`** (Appends custom questions with multiple-choice validation keys).

### 4. Child API Endpoints (`/child/*`)
*   **`POST /child/game/{id}/finish`** (Validates score threshold, appends points to child profile, creates activity log entry).
*   **`POST /child/quiz/{id}/submit`** (Saves answer details, computes correctness score, releases rewards if rules met).

---

## PHASE 7: Environment & Setup Configuration

To run **Kind Step**, ensure your server matches these environments:

*   **Runtime Core:** PHP ^8.2 (with JSON, PDO, BCMath, and OpenSSL extensions activated).
*   **Package Managers:** Composer v2.x and NPM (Node v18+ recommended).
*   **Storage & Caching:** MySQL / MariaDB Server.
*   **Stripe Gateway:** Cashier requires `STRIPE_KEY` and `STRIPE_SECRET` to process billing callbacks.

### Standard Environment Checklist (`.env`)
```ini
APP_NAME="Kind Step"
APP_ENV=local
APP_KEY=base64:fUSDKN7a0jj/9Wn6e/eowmkU/3vMUMw3N7Wv0dwGgoY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kind_step
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=kindsteep@gmail.com
MAIL_PASSWORD="your-app-password"
MAIL_ENCRYPTION=tls
```

---

## PHASE 8: Installation Guide

Follow these sequential commands to bring up the project locally:

1.  **Clone code repository:**
    ```bash
    git clone https://github.com/user/ocd-and-adhd.git
    cd ocd-and-adhd
    ```
2.  **Install dependencies:**
    ```bash
    composer install
    npm install
    ```
3.  **Establish Configuration:**
    ```bash
    copy .env.example .env
    php artisan key:generate
    ```
4.  **Create Database:**
    *   Create a local schema named `kind_step` inside your MySQL engine.
5.  **Initialize Schema & Seeds:**
    ```bash
    php artisan migrate --seed
    ```
    *(Optional)* Import pre-configured datasets:
    ```bash
    mysql -u root -p kind_step < kind_step.sql
    ```
6.  **Run Development Servers:**
    Run the Artisan server alongside the asset bundler:
    ```bash
    npm run dev
    ```

---

## PHASE 9: Tools & Utilities Analysis

*   **`EmailSettingsController`**: Grants Admins real-time panel access to configure SMTP servers safely on the fly (updating runtime configurations).
*   **`Laravel Pail`**: Integrated development logger to stream errors inside console panes instantly.
*   **`TreatmentPlan Builder`**: Custom parser matching therapist diagnostic notes to specific Game/Quiz assets based on a child's condition constraints.

---

## PHASE 10: Security Review & Guardrails

1.  **Child Access Boundaries:** The application implements a standalone `child.auth` session provider separate from standard parent/doctor session identifiers. This prevents children from accessing administrative routes.
2.  **Validation System:** Every public controller form validates structures (`OnboardingController` parses and rejects malformed fields, check-email endpoints confirm uniqueness).
3.  **Role Verification Middleware:** Route groups leverage `role:admin`, `role:doctor`, and `role:parent` middleware checks to block vertical privilege escalation.
4.  **Recommendations:**
    *   Secure child username endpoints with throttles to prevent dictionary attacks on child user profiles.
    *   Validate manual payment proof uploads to prevent remote file execution bugs.

---

## PHASE 11: Deployment Guidelines

1.  **Build Assets:** Run `npm run build` on your build environment before uploading files.
2.  **Optimize Bootstrappers:** Execute config and route caching commands on production:
    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```
3.  **Web Server Routing:** Configure Apache `.htaccess` or Nginx `try_files` redirect rules to root requests directly to `public/index.php`.

---

## PHASE 12: Developer Knowledge Transfer

*   **Child Account Isolation:** Standard web users use Laravel's default `web` auth guard. Children authenticate against a custom `child` database guard.
*   **Conditional Seeders:** Always check the `database/seeders` files when appending new clinical exercises to ensure the games link cleanly to correct therapist profiles.
*   **Manual Payments Flow:** When checking payments, ensure the child status update triggers a corresponding update to the `access_expiry` parameter to allow continuous system access.
