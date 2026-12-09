# ECR Repository
resource "aws_ecr_repository" "blood_bank" {
  name                 = var.ecr_repo_name
  image_tag_mutability = "MUTABLE"

  image_scanning_configuration {
    scan_on_push = true
  }

  tags = { Name = "blood-bank-ecr" }
}
