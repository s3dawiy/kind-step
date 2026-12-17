# Kind Step — Pediatric ADHD & OCD Therapy & Cognitive Gaming SaaS (Open-Source Sample)

![Laravel](https://img.shields.io/badge/Laravel_12-PHP_8.2+-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Stripe](https://img.shields.io/badge/Laravel_Cashier-Stripe-635BFF?style=for-the-badge&logo=stripe&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-28_Migrations-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

> Therapist-supervised pediatric behavioral healthcare SaaS connecting Psychologists/Doctors, Parents, Children, and Admins (`32` Controllers, `18` Models, `28` Migrations).

## System Modules

```mermaid
flowchart LR
  DOC["Psychologists & Doctors"] --> CORE["Laravel 12 Platform (32 Controllers · 28 Migrations)"]
  PAR["Parents (Stripe Cashier Subscriptions)"] --> CORE
  KID["Children (Therapy Quizzes & Cognitive Mini-Games)"] --> CORE
  CORE --> DB[("MySQL Relational Schema")]
```

---
**Author:** [Ziad Sadawy](https://s3dawy.vercel.app) · [LinkedIn](https://linkedin.com/in/s3dawy)
