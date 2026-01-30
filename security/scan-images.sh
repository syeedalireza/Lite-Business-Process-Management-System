#!/bin/bash

# Docker Image Security Scanning Script
# Uses Docker Scout and Trivy for comprehensive security scanning

set -e

echo "============================================"
echo "Docker Image Security Scan"
echo "============================================"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to check if command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Check for Docker Scout
if command_exists docker; then
    echo "${GREEN}✓${NC} Docker is installed"
else
    echo "${RED}✗${NC} Docker is not installed"
    exit 1
fi

# Scan backend image
echo ""
echo "${YELLOW}Scanning Backend Image...${NC}"
echo "----------------------------------------"
docker scout cves bpms_backend || echo "${YELLOW}Docker Scout not available, skipping...${NC}"

# Scan frontend image
echo ""
echo "${YELLOW}Scanning Frontend Image...${NC}"
echo "----------------------------------------"
docker scout cves bpms_frontend || echo "${YELLOW}Docker Scout not available, skipping...${NC}"

# Scan nginx image
echo ""
echo "${YELLOW}Scanning Nginx Image...${NC}"
echo "----------------------------------------"
docker scout cves bpms_nginx || echo "${YELLOW}Docker Scout not available, skipping...${NC}"

# Check for Trivy
if command_exists trivy; then
    echo ""
    echo "${GREEN}✓${NC} Trivy is installed"
    
    echo ""
    echo "${YELLOW}Running Trivy scan on Backend...${NC}"
    trivy image --severity HIGH,CRITICAL bpms_backend
    
    echo ""
    echo "${YELLOW}Running Trivy scan on Frontend...${NC}"
    trivy image --severity HIGH,CRITICAL bpms_frontend
    
    echo ""
    echo "${YELLOW}Running Trivy scan on Nginx...${NC}"
    trivy image --severity HIGH,CRITICAL bpms_nginx
else
    echo "${YELLOW}⚠${NC} Trivy is not installed. Install with: choco install trivy"
fi

echo ""
echo "${GREEN}Security scan complete!${NC}"
echo "============================================"
