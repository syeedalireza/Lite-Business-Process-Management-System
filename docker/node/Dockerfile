# Node.js Dockerfile for React frontend development
FROM node:20-alpine

# Install bash for better shell support
RUN apk add --no-cache bash git

# Set working directory
WORKDIR /var/www/frontend

# Create non-root user
RUN addgroup -g 1000 nodeuser && adduser -D -u 1000 -G nodeuser nodeuser

# Change ownership of working directory
RUN chown -R nodeuser:nodeuser /var/www/frontend

# Switch to non-root user
USER nodeuser

# Expose Vite dev server port
EXPOSE 5173

# Start Vite dev server with host 0.0.0.0 to allow Docker networking
CMD ["sh", "-c", "npm install && npm run dev -- --host 0.0.0.0"]
