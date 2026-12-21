
-- $comment: License keys and pings

CREATE TABLE license_keys (
    license_key VARCHAR(255) PRIMARY KEY,
    created_at DATETIME NOT NULL,
    target TEXT,
    usage_limit INTEGER,
    expires_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE utf8mb4_unicode_ci;

CREATE TABLE grant_requests (
    id INTEGER UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    created_at DATETIME NOT NULL,
    ip_address VARCHAR(64),
    local_uuid VARCHAR(255),
    license_key VARCHAR(255),
    result_code VARCHAR(16),

    INDEX grant_requests_ia_idx (ip_address),
    INDEX grant_requests_lu_idx (local_uuid),
    INDEX grant_requests_lk_idx (license_key),
    INDEX grant_requests_rc_idx (result_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE utf8mb4_unicode_ci;

CREATE TABLE pings (
    id INTEGER UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    created_at DATETIME NOT NULL,
    ip_address VARCHAR(64),
    local_uuid VARCHAR(255),
    event_name VARCHAR(64),
    event_data TEXT,

    INDEX pings_ia_idx (ip_address),
    INDEX pings_lu_idx (local_uuid),
    INDEX pings_en_idx (event_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE utf8mb4_unicode_ci;
