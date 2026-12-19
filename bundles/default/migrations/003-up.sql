
-- $comment: Feedbacks and contacts

CREATE TABLE feedbacks (
    id INTEGER UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    uid VARCHAR(64) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,

    id_user INTEGER UNSIGNED,
    id_app_instance INTEGER UNSIGNED,

    topic VARCHAR(255),
    description TEXT,
    contact TEXT,

    is_read BOOLEAN NOT NULL DEFAULT false,
    is_answered BOOLEAN NOT NULL DEFAULT false,

    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (id_app_instance) REFERENCES app_instances(id) ON DELETE SET NULL
);

CREATE TABLE contacts (
    id INTEGER UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    uid VARCHAR(64) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,

    id_user INTEGER UNSIGNED,
    id_app_instance INTEGER UNSIGNED,

    email VARCHAR(255),
    description TEXT,

    is_read BOOLEAN NOT NULL DEFAULT false,
    is_answered BOOLEAN NOT NULL DEFAULT false,

    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (id_app_instance) REFERENCES app_instances(id) ON DELETE SET NULL
);
