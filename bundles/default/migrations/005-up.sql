
-- $comment: URL Shortener

CREATE TABLE short_urls (
    public_slug VARCHAR(64) PRIMARY KEY,
    created_at DATETIME NOT NULL,
    url TEXT,
    expires_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE utf8mb4_unicode_ci;

CREATE TABLE short_urls_access (
    id INTEGER UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    public_slug VARCHAR(64) NOT NULL,
    created_at DATETIME NOT NULL,
    ip_address VARCHAR(64),
    user_agent TEXT,
    tracking_code VARCHAR(64),

    FOREIGN KEY (public_slug) REFERENCES short_urls(public_slug) ON DELETE CASCADE,

    INDEX short_urls_access_ps_idx (public_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE utf8mb4_unicode_ci;
