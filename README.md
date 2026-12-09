# 🩸 Blood Bank Management System – AWS DevOps Project

I worked on this Blood Bank Management project to practise how an application can be deployed and managed using AWS and DevOps tools. The application is based on PHP and MySQL. I used an existing project as a reference, then made changes based on my requirements and worked on the AWS setup, containerisation, CI/CD pipeline, Kubernetes deployment and troubleshooting.

This is my implementation of the project. I am not claiming that I developed the original application code from scratch. My main work was on the DevOps and deployment side, along with the changes I made to the application and its configuration.

> **Note:** The screenshots below are from my project implementation. AWS resources may have been stopped or deleted after the practice. Before deploying again, check the current Terraform files, endpoints, credentials, image tags and AWS resource status.

## Contents
- [Architecture](#architecture)
- [Technology stack](#technology-stack)
- [Repository layout](#repository-layout)
- [AWS configuration](#aws-configuration)
- [Deployment guide](#deployment-guide)
- [CI/CD workflow](#cicd-workflow)
- [Monitoring and validation](#monitoring-and-validation)
- [Troubleshooting performed](#troubleshooting-performed)
- [Security](#security)
- [Cleanup](#cleanup)

## Architecture

```text
Developer
   |
   | git push
   v
GitHub repository
   |
   v
Jenkins on EC2 (CI)
   |-- Checkout source
   |-- Build / validate Docker image
   |-- Push versioned image to Amazon ECR
   |-- Update Kubernetes image tag in Git
   v
Amazon ECR                         GitHub: kubernetes/
   |                                      |
   | image pull                           | Argo CD watches Git
   v                                      v
Amazon EKS <------------------------- Argo CD (CD / GitOps)
   |
   v
PHP application pods
   |
   | TCP 3306
   v
Amazon RDS for MySQL

Users ---> Load Balancer / NGINX Ingress ---> Kubernetes Service ---> PHP pods

EC2 and configured platform logs ---> Amazon CloudWatch
```

**Tool responsibilities**
- Terraform provisions AWS infrastructure.
- Jenkins performs CI: checkout, build, image push to ECR, and manifest update in Git.
- Argo CD performs CD: watches the `kubernetes/` directory and reconciles EKS to Git.
- ECR stores container images; EKS runs the application; RDS stores relational data.
- CloudWatch stores configured instance/platform logs.

## Project screenshots

These screenshots show the application and the CI/CD flow I worked on.

### Blood Bank application

The home page has options to register as a donor and search for donors. The numbers shown in the cards are the values displayed by the application UI; they should not be treated as verified live platform statistics.

![Blood Bank application home page](docs/images/blood-bank-home.webp)

### Jenkins CI pipeline

I configured the Jenkins pipeline to run the CI stages, including source checkout, Docker image build, pushing the image to Amazon ECR, updating the Kubernetes manifest and cleanup.

![Jenkins blood-bank-ci pipeline](docs/images/jenkins-ci-pipeline.webp)

### Argo CD application status

Argo CD is used for the CD part. This screenshot shows the `blood-bank-app` application in a Healthy and Synced state, with auto-sync enabled. Argo CD watches the Git repository and applies the Kubernetes manifests to the cluster.

![Argo CD blood-bank application](docs/images/argocd-application.webp)

## Technology stack

| Layer | Technology |
|---|---|
| Application | PHP, HTML, CSS |
| Database | MySQL on Amazon RDS |
| Containerization | Docker, Docker Compose |
| CI | Jenkins |
| Image registry | Amazon ECR |
| CD / GitOps | Argo CD |
| Orchestration | Kubernetes / Amazon EKS |
| Infrastructure as Code | Terraform |
| Cloud | AWS |
| Monitoring and logs | Amazon CloudWatch |
| Ingress | NGINX Ingress Controller / AWS load balancer |
| Version control | Git, GitHub |

## Repository layout

The project structure evolved during implementation. Confirm the actual files in the repository before running commands.

```text
blood-bank-aws-devops/
├── app/                         # PHP application source (if organized here)
├── database/
│   └── init.sql                 # Schema and initial data
├── terraform/
│   ├── main.tf                  # Provider and backend
│   ├── variables.tf             # Input variables
│   ├── vpc.tf                   # VPC, subnets, routing, NAT
│   ├── security_groups.tf       # Network rules
│   ├── ec2.tf                   # Jenkins EC2 and IAM role
│   ├── rds.tf                   # RDS MySQL
│   ├── ecr.tf                   # ECR repository
│   ├── eks.tf                   # EKS cluster and node group
│   ├── cloudwatch.tf            # Logging resources
│   └── outputs.tf               # Deployment outputs
├── jenkins/
│   └── Jenkinsfile              # CI pipeline only
├── kubernetes/
│   ├── deployment.yml
│   ├── app-service.yml
│   ├── configmaps.yml
│   ├── secrets.yml              # Template only; never commit real secrets
│   ├── ingress.yml
│   ├── hpa.yml
│   └── argocd-app.yml
├── Dockerfile
├── compose.yml
├── .gitignore
└── README.md
```

The application uses managed RDS, so an unused MySQL StatefulSet should not be deployed alongside it. Keep the Kubernetes manifests in `kubernetes/`; this is the path Argo CD is configured to monitor.

## AWS configuration

Reference values used during the implementation:

| Resource | Value |
|---|---|
| Region | `us-east-1` |
| Jenkins EC2 | `m7i-flex.large`, Ubuntu |
| EC2 key pair | `flm` |
| RDS engine | MySQL 8.0 |
| RDS instance class | `db.t3.micro` |
| Database | `customers` |
| Database username | `admin` |
| ECR repository | `blood-bank-app` |
| EKS cluster | `blood-bank-cluster` |
| EKS worker nodes | 2 × `t3.medium` |
| Terraform state | S3 backend |
| Kubernetes namespace | `blood-bank` |

Use your own AWS account ID and current Terraform outputs. Do not hard-code account IDs or credentials in shared files.

The database password previously used in this learning exercise was shared during troubleshooting. Treat it as compromised: rotate it in RDS and update the runtime secret before deploying again.

## Deployment guide

### 1. Prerequisites

Install and verify:
- AWS CLI v2
- Terraform compatible with the project's provider lock file
- Git
- kubectl compatible with the EKS Kubernetes version
- Docker (for local image build/test)

```bash
aws --version
terraform version
git --version
kubectl version --client
docker --version
```

You also need an AWS identity permitted to provision the configured resources, the GitHub repository, and a repository-scoped GitHub token for Jenkins. Prefer IAM roles or IAM Identity Center; do not use root access keys.

### 2. Clone and inspect the repository

```bash
git clone https://github.com/satishpolaka/blood-bank-aws-devops.git
cd blood-bank-aws-devops
git status
```

Check that `terraform/`, `jenkins/Jenkinsfile`, `kubernetes/`, `database/`, and `Dockerfile` exist. Review the Docker build context and use `.dockerignore` so Terraform files, local state, and unrelated files are not copied into the application image.

### 3. Configure AWS CLI

```bash
aws configure
aws sts get-caller-identity
aws configure get region
```

Confirm the identity and region are correct before creating resources. The project region is `us-east-1`.

### 4. Provision AWS infrastructure with Terraform

```bash
cd terraform
terraform init
terraform fmt -recursive
terraform validate
terraform plan -out=tfplan
terraform show tfplan
terraform apply tfplan
```

Review the plan carefully before applying. The Terraform configuration was designed to create:
- VPC, public/private subnets, internet gateway, NAT gateway, route tables and associations
- Security groups for Jenkins, EKS and RDS
- Jenkins EC2 instance and instance IAM role
- RDS MySQL instance and DB subnet group
- ECR repository
- EKS control plane, IAM roles and managed node group
- CloudWatch logging resources
- S3-backed Terraform state

The recorded run created 28 resources; this number can change with code/provider changes.

**Networking/security checks**
- Keep RDS private; allow TCP 3306 only from the application/EKS security group.
- Place worker nodes in private subnets if that is the selected design; ensure they have required outbound access through NAT or VPC endpoints.
- Public load balancer subnets must be public and span the required Availability Zones.
- Restrict SSH, Jenkins 8080, and Argo CD administration to trusted IPs/access paths.
- Do not commit Terraform state, plan files, `.terraform/`, or secrets.
- S3 state bucket should have encryption, versioning, and restrictive access. Terraform state may contain sensitive values.

Use actual Terraform outputs for the Jenkins address, RDS endpoint, ECR URL and cluster details. Do not reuse an old endpoint from a previous deployment.

### 5. Configure Jenkins

Open the Jenkins address from Terraform outputs:

```text
http://<JENKINS_PUBLIC_IP_OR_DNS>:8080
```

For a real public deployment, restrict access and use HTTPS rather than leaving the administration port open to everyone.

On the Jenkins EC2 instance, retrieve the initial password:

```bash
sudo cat /var/lib/jenkins/secrets/initialAdminPassword
java -version
```

Java 21 was required in this implementation. Complete the Jenkins setup wizard and install the required plugins.

**Add GitHub credentials**
1. Open **Manage Jenkins → Credentials**.
2. Add a **Username with password** credential.
3. Username: your GitHub username.
4. Password: repository-scoped GitHub PAT.
5. Credential ID: `github-creds` (the Jenkinsfile references this ID).

Never put the PAT directly in the Jenkinsfile. Use Jenkins credentials binding.

**ECR permissions:** Attach an IAM role to the Jenkins EC2 instance with only the ECR permissions needed to authenticate and push to `blood-bank-app`. Do not store AWS access keys in Jenkins jobs.

**Create the pipeline**
1. Jenkins → **New Item** → name `blood-bank-ci` → **Pipeline**.
2. Definition: **Pipeline script from SCM**.
3. SCM: Git.
4. Repository: `https://github.com/satishpolaka/blood-bank-aws-devops.git`
5. Branch: `*/main`.
6. Script path: `jenkins/Jenkinsfile`.
7. Select the GitHub credential if required, then Save.

Jenkins is CI only. It should build/test, push the image to ECR, update the manifest image tag, and push the manifest change to Git. Argo CD deploys it.

### 6. Connect to EKS

Run from an AWS-authorized terminal:

```bash
aws eks update-kubeconfig \
  --region us-east-1 \
  --name blood-bank-cluster

kubectl get nodes
kubectl get namespaces
```

The EC2/Jenkins role needed an EKS access entry and an associated access policy in this implementation. The cluster authentication mode was changed to `API_AND_CONFIG_MAP`.

Example (replace the role ARN with the actual role):

```bash
aws eks create-access-entry \
  --cluster-name blood-bank-cluster \
  --principal-arn <IAM_ROLE_ARN> \
  --region us-east-1

aws eks associate-access-policy \
  --cluster-name blood-bank-cluster \
  --principal-arn <IAM_ROLE_ARN> \
  --policy-arn arn:aws:eks::aws:cluster-access-policy/AmazonEKSClusterAdminPolicy \
  --access-scope type=cluster \
  --region us-east-1
```

Use cluster-admin only for a controlled administrator. Jenkins should receive narrower permissions where practical.

### 7. Install Argo CD

```bash
kubectl create namespace argocd

kubectl apply -n argocd \
  -f https://raw.githubusercontent.com/argoproj/argo-cd/stable/manifests/install.yaml

kubectl get pods -n argocd -w
```

For initial access, port-forward:

```bash
kubectl port-forward svc/argocd-server -n argocd 8080:443
```

Open `https://localhost:8080`. Retrieve the initial admin password:

```bash
kubectl get secret argocd-initial-admin-secret \
  -n argocd \
  -o jsonpath="{.data.password}" | base64 -d
```

Change the initial password. Do not expose the Argo CD admin interface publicly without HTTPS and strong access controls.

Check `kubernetes/argocd-app.yml`. It should reference:
- Repository: `https://github.com/satishpolaka/blood-bank-aws-devops`
- Revision: `main`
- Path: `kubernetes`
- Destination: in-cluster EKS API
- Namespace: `blood-bank`

Apply it:

```bash
kubectl apply -f kubernetes/argocd-app.yml
kubectl get applications -n argocd
```

### 8. Initialize the RDS database

Use the current RDS endpoint from Terraform outputs or the AWS console:

```bash
mysql -h <RDS_ENDPOINT> -P 3306 -u admin -p
```

If the reviewed initialization script creates the database and tables, run:

```bash
mysql -h <RDS_ENDPOINT> -P 3306 -u admin -p < database/init.sql
```

Do not blindly rerun inserts if the database is already initialized; check existing schema/data first.

The PHP application should receive database settings at runtime:
- Non-sensitive values (`DB_HOST`, `DB_NAME`, etc.) from a ConfigMap.
- Password from a Kubernetes Secret or preferably AWS Secrets Manager integration.
- Deployment environment variables should reference those objects.

Base64-encoding a Kubernetes Secret is not encryption. Never commit real secret values. Ensure the RDS security group allows port 3306 only from the EKS application/node security group and that private routing permits the connection.

### 9. Run the CI/CD deployment

Before building, confirm Jenkins can clone GitHub, access ECR using its instance role, build Docker images, and push the manifest update with the Jenkins GitHub credential. Confirm the Kubernetes Deployment points to the correct ECR image and the ConfigMap/Secret reference the current RDS database.

In Jenkins, open `blood-bank-ci` and click **Build Now**.

Expected pipeline:
1. Checkout source.
2. Build and validate the Docker image.
3. Authenticate to ECR.
4. Build a uniquely tagged image.
5. Push the image to ECR.
6. Update the image tag in `kubernetes/deployment.yml`.
7. Commit and push the manifest change to GitHub.

Argo CD detects the Git change and syncs the manifests to EKS. Check:

```bash
kubectl get pods -n blood-bank -w
kubectl get deployments,services,ingress -n blood-bank
kubectl get applications -n argocd
```

### 10. Access the live application

```bash
kubectl get ingress -n blood-bank
kubectl get svc -n blood-bank
```

Open the external hostname/address reported by the Ingress or LoadBalancer service. Verify:
- Login/home page loads.
- User registration works.
- Donor registration persists in RDS.
- Donor search returns records.
- Admin functions work.
- Pods remain healthy after a restart or rollout.

For a public production service, add a domain, HTTPS/TLS, secure cookies, appropriate authentication, backups, and a tested recovery process.

## CI/CD workflow

```text
Git push
   |
   v
Jenkins CI
   |-- Checkout
   |-- Build / test
   |-- Docker build
   |-- Push image to ECR
   |-- Update Kubernetes image tag
   |-- Git push
   v
Argo CD observes Git change
   |
   v
Argo CD syncs Kubernetes manifests
   |
   v
EKS rolling deployment
   |
   v
Application serves requests using RDS
```

## Monitoring and validation

**Kubernetes**

```bash
kubectl get pods -n blood-bank -o wide
kubectl get events -n blood-bank --sort-by=.metadata.creationTimestamp
kubectl top nodes
kubectl top pods -n blood-bank
kubectl logs deployment/blood-bank-deployment -n blood-bank --tail=100
```

Metrics Server was installed during troubleshooting to provide CPU/memory metrics for HPA.

**Jenkins:** Review build console output, executor availability, disk usage, and Docker image/cache accumulation. Jenkins previously went offline when disk usage was high; removing unneeded test containers/images freed space. Use a controlled cleanup policy and preserve images needed for rollback.

**CloudWatch:** Terraform included logging resources and an EC2 CloudWatch Agent configuration. Verify the actual log group/streams in the AWS console. The earlier manually used log group was `myapache-error-log`; use the name in the current Terraform/agent config. An EC2 agent alone does not automatically collect all EKS container logs; configure EKS logging/Container Insights or Fluent Bit if required.

## Troubleshooting performed

While implementing and deploying the project, I faced the following issues and worked through them.

| Issue | Root cause | Resolution |
|---|---|---|
| AWS/Terraform access denied | IAM identity lacked required permissions | Adjusted IAM permissions. AdministratorAccess was used during the learning exercise; replace it with least privilege. |
| EC2 role could not access EKS | Cluster access entry/policy missing | Configured EKS access entry and access policy; enabled `API_AND_CONFIG_MAP` authentication mode. |
| Jenkins setup/runtime issue | Installed Java version was too old | Upgraded Jenkins host to Java 21. |
| Jenkins could not push manifest change | Git push was not using a credential binding | Added GitHub credential `github-creds` and used credentials binding in Jenkinsfile. |
| Git push rejected (non-fast-forward) | Jenkins had already pushed an image-tag update | Integrated remote commits using `git pull --rebase` before pushing local commits. |
| Application DB connection failed | App/configmap still referenced an old RDS endpoint | Updated PHP and Kubernetes configuration to the current RDS endpoint. |
| Pods entered `CrashLoopBackOff` | Liveness probe called `index.php`; database failure handling caused Apache/PHP process to exit | Added a dedicated lightweight `health.php` endpoint and configured probes to use it. |
| PHP mysqli connection caused unhandled exception | PHP 8.1 mysqli strict exception behavior differed from the app's previous assumptions | Adjusted mysqli error handling and made connection failures explicit rather than unexpectedly terminating the web process. |
| Login/session lost between requests | File-based PHP sessions were local to individual pods | Centralized PHP session storage in MySQL RDS so replicas share session state. |
| HPA had no CPU metrics | Metrics Server unavailable | Installed Metrics Server and verified resource metrics. |
| Argo CD reverted manual image change | Git was the desired state and auto-sync reconciled manual cluster changes | Made the desired change in Git and let Argo CD synchronize it. |
| Jenkins executor went offline | Disk pressure from accumulated Docker images/containers | Removed unneeded test containers/images and freed disk space. |
| MySQL StatefulSet stayed Pending | Application architecture uses managed RDS, not an in-cluster database | Removed the unused StatefulSet from the deployment path. |

Useful diagnostics:

```bash
kubectl describe pod <POD_NAME> -n blood-bank
kubectl logs <POD_NAME> -n blood-bank
kubectl logs <POD_NAME> -n blood-bank --previous
kubectl describe deployment blood-bank-deployment -n blood-bank
kubectl get applications -n argocd
kubectl describe application blood-bank-app -n argocd
kubectl top nodes
kubectl top pods -n blood-bank
```

## Security

This is a portfolio/learning implementation, not a certified healthcare platform. Before real use:

- Rotate any database password or GitHub token ever shared in chat, logs, or Git history.
- Removing a secret from the latest commit does not invalidate it; revoke and rotate exposed credentials.
- Use Secrets Manager or a secure secret integration; do not commit plaintext or base64 secrets.
- Replace broad `AdministratorAccess` and `eks:*` permissions with least-privilege policies.
- Restrict SSH, Jenkins, and Argo CD administration.
- Keep RDS private and restrict inbound database access to the application security group.
- Use HTTPS/TLS, secure cookies, proper authentication, image scanning, and regular patching.
- Enable RDS backups, encryption, retention, and test restores.
- Use synthetic donor data in a demo. Do not process real donor/health data without privacy, security, clinical, and regulatory review.

## Cleanup

AWS resources can continue to incur charges while running. Review the Terraform state and destroy plan before deleting anything.

```bash
cd terraform
terraform state list
terraform plan -destroy
```

Only after confirming the plan targets the intended learning environment and backing up required data:

```bash
terraform destroy
```

Before cleanup:
- Export database data you need.
- Decide whether to retain a final RDS snapshot.
- Check for resources created manually and not tracked by Terraform (load balancers, EBS volumes, snapshots, Elastic IPs, log groups, ECR images).
- Do not manually delete AWS-managed network interfaces while their owning service is active.
- Retain the S3 Terraform state bucket until cleanup/state review is complete.

## What I worked on

- Provisioning AWS infrastructure using Terraform and managing remote state in S3.
- Setting up AWS networking with public and private subnets, routing and database access rules.
- Configuring Jenkins CI to build Docker images and push them to Amazon ECR.
- Deploying the application workload on Amazon EKS.
- Using Argo CD for GitOps-based deployment.
- Connecting the application to MySQL on Amazon RDS.
- Working on health probes, autoscaling metrics, logging and deployment troubleshooting.
- Troubleshooting IAM, Git, Jenkins, PHP runtime, Kubernetes probes, session handling and disk-space issues.

## Author

**Satish Polaka**

I used an existing application project as a reference and carried out my own implementation changes. My focus was learning and implementing the AWS infrastructure, Docker, Jenkins CI, ECR, EKS, Argo CD and the related troubleshooting.

- GitHub: [@satishpolaka](https://github.com/satishpolaka)
- Repository: [blood-bank-aws-devops](https://github.com/satishpolaka/blood-bank-aws-devops)

---

*Independent learning and portfolio project. Not intended for real donor/health data or clinical use without appropriate review and compliance controls.*
