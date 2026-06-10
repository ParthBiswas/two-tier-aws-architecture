# 📝 Feedback Website — AWS Two-Tier Architecture

A simple feedback collection web application deployed on **AWS** using a secure two-tier architecture. Users can submit their name, email, and feedback through a PHP web form, which stores data in a MySQL database hosted on a private EC2 instance.

---

## 🏗️ Architecture Overview

```
Internet
   │
   ▼
[Internet Gateway]
   │
   ▼
┌──────────────────────────────────────────────┐
│                  VPC                         │
│                                              │
│  ┌─────────────────────┐                    │
│  │   Public Subnet      │                    │
│  │  ┌───────────────┐  │                    │
│  │  │  Web Server   │  │                    │
│  │  │  (EC2 + PHP)  │  │                    │
│  │  └───────────────┘  │                    │
│  └────────┬────────────┘                    │
│           │ (Private Communication)          │
│  ┌────────▼────────────┐                    │
│  │   Private Subnet     │                    │
│  │  ┌───────────────┐  │                    │
│  │  │   DB Server   │  │                    │
│  │  │   (MySQL)     │  │                    │
│  │  └───────────────┘  │                    │
│  └─────────────────────┘                    │
│                                              │
└──────────────────────────────────────────────┘
```

---

## ☁️ AWS Infrastructure

| Resource | Name | Details |
|---|---|---|
| VPC | `feedback-vpc` | Custom VPC with DNS enabled |
| Public Subnet | `public-subnet` | Hosts the Web Server (EC2) |
| Private Subnet | `private-subnet` | Hosts the DB Server (EC2) |
| Internet Gateway | `feedback-igw` | Allows internet traffic to public subnet |
| NAT Gateway | `feedback-nat` | Allows DB server to reach internet (updates) |
| Route Table (Public) | `public-rt` | Routes `0.0.0.0/0` → Internet Gateway |
| Route Table (Private) | `private-rt` | Routes `0.0.0.0/0` → NAT Gateway |
| Security Group | `web-sg` | Allows HTTP (80), HTTPS (443), SSH (22) inbound |
| Security Group | `db-sg` | Allows MySQL (3306), SSH (22) only from `web-sg` |
| EC2 Instance | `Web-Server` | Public, runs httpd + PHP |
| EC2 Instance | `DB-Server` | Private, runs MySQL |

---

## 🔒 Security Groups

### Web Server Security Group (`web-sg`)
| Type | Protocol | Port | Source |
|---|---|---|---|
| HTTP | TCP | 80 | `0.0.0.0/0` |
| HTTPS | TCP | 443 | `0.0.0.0/0` |
| SSH | TCP | 22 | Your IP only |

### DB Server Security Group (`db-sg`)
| Type | Protocol | Port | Source |
|---|---|---|---|
| MySQL/Aurora | TCP | 3306 | `web-sg` (Security Group ID) |
| SSH | TCP | 22 | `web-sg` (via bastion / web server) |

> ⚠️ **Security Note:** The DB server has no inbound internet access. MySQL is only accessible from the Web Server's security group.

---

## 📁 Project Structure

```
feedback-website/
│
├── README.md                  # This file
│
├── web-server/
│   └── index.php              # Main feedback form (PHP + HTML + CSS)
│
├── database/
│   └── setup.sql              # Database, table, and user creation script
│
├── infrastructure/
    └── aws-setup-notes.md     # Step-by-step AWS setup reference

```

---

## 🚀 Deployment Guide

### Prerequisites
- An AWS account
- Basic knowledge of EC2, VPC, and Security Groups
- SSH key pair created in AWS

---

### Step 1 — Create VPC & Networking

1. Create a **VPC** (e.g., `10.0.0.0/16`)
2. Create a **Public Subnet** (e.g., `10.0.0.0/25`) — enable auto-assign public IP
3. Create a **Private Subnet** (e.g., `10.0.1.0/2`)
4. Create and attach an **Internet Gateway** to the VPC
5. Create a **NAT Gateway** in the public subnet (requires an Elastic IP)
6. Create two **Route Tables**:
   - Public RT: add route `0.0.0.0/0 → Internet Gateway`, associate with public subnet
   - Private RT: add route `0.0.0.0/0 → NAT Gateway`, associate with private subnet

---

### Step 2 — Launch EC2 Instances

**Web Server (Public Subnet):**
```bash
# After SSHing into the Web Server
yum update && yum upgrade -y
yum install httpd php php-mysqlnd -y
systemctl start httpd
systemctl enable httpd
```

**DB Server (Private Subnet):**
```bash
# SSH into DB Server via Web Server (jump host)
yum update && yum upgrade -y
yum install mysql-server -y
systemctl start mysql
systemctl enable mysql

# Allow remote connections (bind to 0.0.0.0 in /etc/mysql/mysql.conf.d/mysqld.cnf)
nano /etc/mysql/mysql.conf.d/mysqld.cnf
# Change: bind-address = 0.0.0.0

systemctl restart mysql
```

---

### Step 3 — Set Up the Database

SSH into the DB Server and run the SQL setup script:

```bash
 mysql -u root
```

Then paste the contents of `database/setup.sql`, or run:

```bash
mysql -u root < setup.sql
```

---

### Step 4 — Deploy the Web Application

Copy `web-server/index.php` to the web root on your Web Server:

```bash
sudo cp index.php /var/www/html/index.php
```

Update the database host in `index.php`:
```php
$host = "10.0.1.103"; // Replace with your DB Server's Private IP
```

---

### Step 5 — Test

Open your browser and navigate to your Web Server's **Public IP**:
```
http://www.parthbiswas.space
```

Fill in the form and submit. Check the database to confirm:
```sql
SELECT * FROM feedback_db.user_feedback;
```

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Cloud | AWS EC2, VPC, Subnets, IGW, NAT GW |
| Web Server | httpd |
| Backend | PHP (mysqlnd) |
| Database | MySQL |
| Frontend | HTML5, CSS3 |
| OS | Amazon Linux 2023 (EC2 instances) |

---

## ⚠️ Important Security Reminders

- **Never commit real credentials** to GitHub. The password in `index.php` is a placeholder — use environment variables or AWS Secrets Manager in production.
- Restrict SSH access to **your IP only**, not `0.0.0.0/0`.
- The DB server should **never** have a public IP.
- Consider enabling **HTTPS** using a free SSL certificate (Let's Encrypt / AWS Certificate Manager).

---

## 📌 Future Improvements

- [ ] Move DB credentials to **AWS Secrets Manager** or environment variables
- [ ] Add **HTTPS** support with SSL/TLS
- [ ] Use **RDS (MySQL)** instead of a self-managed DB EC2
- [ ] Add an **Application Load Balancer** for scalability
- [ ] Add input sanitization and CSRF protection on the form

---

## 👨‍💻 Author: Parth Biswas

  GitHub: [@ParthBiswas](https://github.com/ParthBiswas)
  <br>
  LinkedIn: [ParthBiswas](https://www.linkedin.com/in/parthubiswas)
