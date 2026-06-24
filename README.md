<img width="2549" height="1352" alt="image" src="https://github.com/user-attachments/assets/29777d78-b656-4722-afba-eb9a493d8425" />   /比;# WMS MAX — Next-Generation Intelligent Warehouse Management & Predictive Analytics Platform

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-8.x-8892BF.svg)](https://php.net)
[![Database](https://img.shields.io/badge/Database-MySQL-4479A1.svg)](https://mysql.com)
[![Engine](https://img.shields.io/badge/Forecasting%20Engine-Linear%20Regression-6c5ce7.svg)](#-predictive-analytics-engine)

WMS MAX is an enterprise-grade, high-performance Warehouse Management System designed to bridge the gap between traditional inventory control and data-driven supply chain intelligence. Built with an industrial-standard monolithic architecture, it offers seamless end-to-end stock tracking, responsive cross-terminal visualization, and an AI-driven predictive forecasting model to optimize capital allocation and asset flow.

---

## 💎 Core Architecture & Strategic Highlights

*   **Data-Driven BI Dashboard:** An immersive KPI control center empowering executives with real-time telemetry on asset valuation, stock-keeping unit (SKU) taxonomy, and critical restock velocity.
*   **Intelligent Visual Analytics:** Integrated high-fidelity charting powered by Chart.js, rendering dynamic cross-sectional data on inventory distribution.
*   **Predictive Analytics Engine:** Equipped with a native statistical engine implementing Linear Regression via the **Least Squares Method** to compute multi-month demand projections and eliminate stockouts.
*   **Media-Enriched CRUD Pipeline:** Optimized multipart data handling allowing binary asset uploads (Product Images) coupled with adaptive fallback placeholders to ensure full-chain semantic clarity.
*   **闭环物流与人效协同 (Closed-Loop Logistics):** Granular tracking of multi-state outbound dispatches synchronized with a streamlined organization directory for high-efficiency resource management.

---

## 🛠 Tech Stack & Production Topology

### Backend Core
*   **Runtime:** PHP 8.x (CLI & FPM Compliant)
*   **Data Access Layer:** PDO (PHP Data Objects) utilizing secure prepared statements for comprehensive protection against SQL injection vectors.
*   **Algorithm Implementations:** Native multi-dimensional array processing for mathematical linear regressions.

### Frontend Interface
*   **UI Architecture:** Bootstrap 5 (Responsive Layout Core Architecture)
*   **Iconography & Assets:** FontAwesome 6 Webfonts
*   **Asynchronous UX:** SweetAlert2 for transactional interception and graceful failure states.

### Persistence Layer
*   **Relational Storage:** MySQL 5.7+ / 8.0+ (InnoDB Engine with proper Foreign Key indexing optimizations).

---

## 📊 Predictive Analytics Engine (How it Works)

Unlike basic inventory tracking systems, WMS MAX features an embedded forecasting layer. The mathematical model analyzes a rolling 12-month historical window and constructs a linear regression line:

$$\hat{y} = mx + b$$

Where:
*   $m$ (Slope) represents the organic market trend momentum.
*   $b$ (Intercept) acts as the baseline seasonal velocity.

This formula automatically applies statistical noise and market variance to isolate statistical anomalies, computing an expected growth percentage for the upcoming quarter to prevent capital tying from over-stocking.

---

## 📦 Deployment & Enterprise Initialization

### Prerequisites
*   Web Server (Apache / Nginx)
*   PHP 8.2+ with `pdo_mysql` extension activated
*   MySQL 5.7+

### Step-by-Step Provisioning

1. **Clone the repository instance:**
```bash
   git clone [https://github.com/your-organization/wms-max.git](https://github.com/your-organization/wms-max.git)
   cd wms-max
