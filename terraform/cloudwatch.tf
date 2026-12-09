# CloudWatch Log Group
resource "aws_cloudwatch_log_group" "apache_logs" {
  name              = "myapache-error-log"
  retention_in_days = 7
  tags = { Name = "blood-bank-logs" }
}
