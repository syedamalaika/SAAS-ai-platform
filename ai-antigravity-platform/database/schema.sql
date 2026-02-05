-- AI Anti-Gravity Intelligent Simulation Platform
-- Database Schema (Multi-Tenant Architecture)

CREATE DATABASE IF NOT EXISTS ai_antigravity;
USE ai_antigravity;

-- 1. Tenants (Companies)
CREATE TABLE tenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    domain VARCHAR(100) UNIQUE,
    status ENUM('active', 'suspended', 'cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Subscription Plans
CREATE TABLE subscription_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL, -- Free, Pro, Enterprise
    price DECIMAL(10, 2) NOT NULL,
    features TEXT, -- JSON or comma-separated string
    max_simulations INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tenant Subscriptions
CREATE TABLE tenant_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    plan_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES subscription_plans(id)
);

-- 4. Users (Multi-Tenant)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'company_admin', 'engineer', 'viewer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- 5. Anti-Gravity Simulations
CREATE TABLE simulations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    base_force DECIMAL(15, 4), -- Original force in Newtons
    reduced_force DECIMAL(15, 4), -- AI Optimized force
    efficiency_gain DECIMAL(5, 2), -- Percentage
    status ENUM('pending', 'running', 'completed', 'failed') DEFAULT 'pending',
    simulation_data JSON, -- Complex simulation parameters (gravity vectors, load points)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 6. Simulation Logs (Energy Optimization)
CREATE TABLE simulation_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    simulation_id INT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    energy_consumption DECIMAL(10, 4),
    load_balance_ratio DECIMAL(5, 2),
    optimization_note TEXT,
    FOREIGN KEY (simulation_id) REFERENCES simulations(id) ON DELETE CASCADE
);

-- Insert Default Plans
INSERT INTO subscription_plans (name, price, features, max_simulations) VALUES 
('Free', 0.00, 'Basic simulations, 10 Max runs', 10),
('Pro', 49.00, 'Advanced force modeling, Real-time analytics, 100 Max runs', 100),
('Enterprise', 299.00, 'Unlimited simulations, IoT API access, Dedicated support', 999999);
