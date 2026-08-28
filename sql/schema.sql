-- ============================================================================
-- MBSoft — Hostinger MySQL schema
-- Import via hPanel → Databases → phpMyAdmin, or: mysql -u USER -p DBNAME < schema.sql
-- ============================================================================

CREATE TABLE IF NOT EXISTS leads (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Contact form fields
    name            VARCHAR(120)    NOT NULL,
    company         VARCHAR(150)    NULL,
    email           VARCHAR(150)    NOT NULL,
    phone           VARCHAR(30)     NULL,
    industry        VARCHAR(60)     NOT NULL,
    project_type    VARCHAR(60)     NOT NULL,
    budget_range    VARCHAR(40)     NULL,
    message         TEXT            NOT NULL,

    -- Lead lifecycle (for future CRM integration)
    status          ENUM('new', 'contacted', 'qualified', 'won', 'lost') NOT NULL DEFAULT 'new',
    source          VARCHAR(60)     NOT NULL DEFAULT 'website_contact_form',
    notes           TEXT            NULL,

    -- Integration hooks (future CRM / email automation)
    synced_to_crm   TINYINT(1)      NOT NULL DEFAULT 0,
    notified_at     DATETIME        NULL,

    -- Request metadata
    ip_address      VARCHAR(45)     NULL,
    user_agent      VARCHAR(255)    NULL,

    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_leads_status (status),
    INDEX idx_leads_created_at (created_at),
    INDEX idx_leads_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
