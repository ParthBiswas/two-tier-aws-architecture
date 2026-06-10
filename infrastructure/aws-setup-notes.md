# AWS Setup Notes — Feedback Website

A quick reference for the AWS resources created for this project.

---

## VPC Configuration

| Setting | Value |
|---|---|
| CIDR Block | `10.0.0.0/16` |
| DNS Hostnames | Enabled |
| DNS Resolution | Enabled |

---

## Subnets

| Name | Type | CIDR | AZ | Auto-assign Public IP |
|---|---|---|---|---|
| `public-subnet` | Public | `10.0.0.0/25` | e.g. ap-south-1a | Yes |
| `private-subnet` | Private | `10.0.1.0/25` | e.g. ap-south-1a | No |

---

## Gateways

| Resource | Name | Notes |
|---|---|---|
| Internet Gateway | `feedback-igw` | Attached to VPC |
| NAT Gateway | `feedback-nat` | In public subnet; requires Elastic IP |

---

## Route Tables

### Public Route Table (`public-rt`)
| Destination | Target |
|---|---|
| `10.0.0.0/16` | local |
| `0.0.0.0/0` | Internet Gateway |

Associated with: `public-subnet`

### Private Route Table (`private-rt`)
| Destination | Target |
|---|---|
| `10.0.0.0/16` | local |
| `0.0.0.0/0` | NAT Gateway |

Associated with: `private-subnet`

---

## EC2 Instances

| Name | Subnet | Public IP | AMI | Software |
|---|---|---|---|---|
| `Web-Server` | public-subnet | Yes | Amazon Linux 2023 | httpd, PHP, php-mysqlnd |
| `DB-Server` | private-subnet | No | Amazon Linux 2023 | MySQL Server |

---

## Security Groups

### `web-sg` (Web Server)
| Direction | Type | Port | Source |
|---|---|---|---|
| Inbound | HTTP | 80 | `0.0.0.0/0` |
| Inbound | HTTPS | 443 | `0.0.0.0/0` |
| Inbound | SSH | 22 | Your IP |
| Outbound | All traffic | All | `0.0.0.0/0` |

### `db-sg` (DB Server)
| Direction | Type | Port | Source |
|---|---|---|---|
| Inbound | MySQL | 3306 | `web-sg` (SG ID) |
| Inbound | SSH | 22 | `web-sg` (SG ID) |
| Outbound | All traffic | All | `0.0.0.0/0` |

---

## SSH Access to DB Server (via Web Server as Jump Host)

```bash
# From your local machine, SSH into Web Server first
ssh -i Mumbai.pem ec2-user@10.0.0.34

# Then from Web Server, SSH into DB Server using its private IP
ssh -i key.pem ec2-user@10.01.103
```

---

## Estimated AWS Costs (Free Tier Eligible)

| Resource | Free Tier |
|---|---|
| EC2 t3.micro (x2) | free |
| NAT Gateway | ⚠️ NOT free — ~$0.045/hr + data charges |
| Elastic IP (for NAT) | Free when associated |

> 💡 **Tip:** Stop your EC2 instances when not in use to avoid charges. Delete the NAT Gateway when not needed — it's the main cost driver.
