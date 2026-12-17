BEGIN;


CREATE TABLE IF NOT EXISTS public.amenities
(
    id bigserial NOT NULL,
    hotel_id bigint NOT NULL,
    title character varying(255) COLLATE pg_catalog."default" NOT NULL,
    description text COLLATE pg_catalog."default" NOT NULL,
    image character varying(255) COLLATE pg_catalog."default",
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT amenities_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.amenities
    ALTER COLUMN id
    SET (pg_attver=37230904);

ALTER TABLE IF EXISTS public.amenities
    ALTER COLUMN hotel_id
    SET (pg_attver=37230904);

ALTER TABLE IF EXISTS public.amenities
    ALTER COLUMN title
    SET (pg_attver=37230904);

ALTER TABLE IF EXISTS public.amenities
    ALTER COLUMN description
    SET (pg_attver=37230904);

ALTER TABLE IF EXISTS public.amenities
    ALTER COLUMN image
    SET (pg_attver=37230904);

ALTER TABLE IF EXISTS public.amenities
    ALTER COLUMN created_at
    SET (pg_attver=37230904);

ALTER TABLE IF EXISTS public.amenities
    ALTER COLUMN updated_at
    SET (pg_attver=37230904);

CREATE TABLE IF NOT EXISTS public.bookings
(
    id bigserial NOT NULL,
    hotel_id bigint,
    room_id bigint,
    name character varying(255) COLLATE pg_catalog."default" NOT NULL,
    email character varying(255) COLLATE pg_catalog."default" NOT NULL,
    phone character varying(255) COLLATE pg_catalog."default",
    arrival_date date NOT NULL,
    departure_date date NOT NULL,
    adults smallint NOT NULL DEFAULT '1'::smallint,
    children smallint NOT NULL DEFAULT '0'::smallint,
    preferred_contact character varying(255) COLLATE pg_catalog."default" NOT NULL DEFAULT 'email'::character varying,
    notes text COLLATE pg_catalog."default",
    status character varying(255) COLLATE pg_catalog."default" NOT NULL DEFAULT 'pending'::character varying,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT bookings_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN id
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN hotel_id
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN room_id
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN name
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN email
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN phone
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN arrival_date
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN departure_date
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN adults
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN children
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN preferred_contact
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN notes
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN status
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN created_at
    SET (pg_attver=37292168);

ALTER TABLE IF EXISTS public.bookings
    ALTER COLUMN updated_at
    SET (pg_attver=37292168);

CREATE TABLE IF NOT EXISTS public.cache
(
    key character varying(255) COLLATE pg_catalog."default" NOT NULL,
    value text COLLATE pg_catalog."default" NOT NULL,
    expiration integer NOT NULL,
    CONSTRAINT cache_pkey PRIMARY KEY (key)
);

ALTER TABLE IF EXISTS public.cache
    ALTER COLUMN key
    SET (pg_attver=37026328);

ALTER TABLE IF EXISTS public.cache
    ALTER COLUMN value
    SET (pg_attver=37026328);

ALTER TABLE IF EXISTS public.cache
    ALTER COLUMN expiration
    SET (pg_attver=37026328);

CREATE TABLE IF NOT EXISTS public.cache_locks
(
    key character varying(255) COLLATE pg_catalog."default" NOT NULL,
    owner character varying(255) COLLATE pg_catalog."default" NOT NULL,
    expiration integer NOT NULL,
    CONSTRAINT cache_locks_pkey PRIMARY KEY (key)
);

ALTER TABLE IF EXISTS public.cache_locks
    ALTER COLUMN key
    SET (pg_attver=37041816);

ALTER TABLE IF EXISTS public.cache_locks
    ALTER COLUMN owner
    SET (pg_attver=37041816);

ALTER TABLE IF EXISTS public.cache_locks
    ALTER COLUMN expiration
    SET (pg_attver=37041816);

CREATE TABLE IF NOT EXISTS public.failed_jobs
(
    id bigserial NOT NULL,
    uuid character varying(255) COLLATE pg_catalog."default" NOT NULL,
    connection text COLLATE pg_catalog."default" NOT NULL,
    queue text COLLATE pg_catalog."default" NOT NULL,
    payload text COLLATE pg_catalog."default" NOT NULL,
    exception text COLLATE pg_catalog."default" NOT NULL,
    failed_at timestamp(0) without time zone NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT failed_jobs_pkey PRIMARY KEY (id),
    CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid)
);

ALTER TABLE IF EXISTS public.failed_jobs
    ALTER COLUMN id
    SET (pg_attver=37117144);

ALTER TABLE IF EXISTS public.failed_jobs
    ALTER COLUMN uuid
    SET (pg_attver=37117144);

ALTER TABLE IF EXISTS public.failed_jobs
    ALTER COLUMN connection
    SET (pg_attver=37117144);

ALTER TABLE IF EXISTS public.failed_jobs
    ALTER COLUMN queue
    SET (pg_attver=37117144);

ALTER TABLE IF EXISTS public.failed_jobs
    ALTER COLUMN payload
    SET (pg_attver=37117144);

ALTER TABLE IF EXISTS public.failed_jobs
    ALTER COLUMN exception
    SET (pg_attver=37117144);

ALTER TABLE IF EXISTS public.failed_jobs
    ALTER COLUMN failed_at
    SET (pg_attver=37117144);

CREATE TABLE IF NOT EXISTS public.features
(
    id bigserial NOT NULL,
    hotel_id bigint NOT NULL,
    title character varying(255) COLLATE pg_catalog."default" NOT NULL,
    description text COLLATE pg_catalog."default" NOT NULL,
    image character varying(255) COLLATE pg_catalog."default",
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT features_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.features
    ALTER COLUMN id
    SET (pg_attver=37188384);

ALTER TABLE IF EXISTS public.features
    ALTER COLUMN hotel_id
    SET (pg_attver=37188384);

ALTER TABLE IF EXISTS public.features
    ALTER COLUMN title
    SET (pg_attver=37188384);

ALTER TABLE IF EXISTS public.features
    ALTER COLUMN description
    SET (pg_attver=37188384);

ALTER TABLE IF EXISTS public.features
    ALTER COLUMN image
    SET (pg_attver=37188384);

ALTER TABLE IF EXISTS public.features
    ALTER COLUMN created_at
    SET (pg_attver=37188384);

ALTER TABLE IF EXISTS public.features
    ALTER COLUMN updated_at
    SET (pg_attver=37188384);

CREATE TABLE IF NOT EXISTS public.hotels
(
    id bigserial NOT NULL,
    name character varying(255) COLLATE pg_catalog."default" NOT NULL,
    description text COLLATE pg_catalog."default" NOT NULL,
    image character varying(255) COLLATE pg_catalog."default",
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT hotels_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.hotels
    ALTER COLUMN id
    SET (pg_attver=37164448);

ALTER TABLE IF EXISTS public.hotels
    ALTER COLUMN name
    SET (pg_attver=37164448);

ALTER TABLE IF EXISTS public.hotels
    ALTER COLUMN description
    SET (pg_attver=37164448);

ALTER TABLE IF EXISTS public.hotels
    ALTER COLUMN image
    SET (pg_attver=37164448);

ALTER TABLE IF EXISTS public.hotels
    ALTER COLUMN created_at
    SET (pg_attver=37164448);

ALTER TABLE IF EXISTS public.hotels
    ALTER COLUMN updated_at
    SET (pg_attver=37164448);

CREATE TABLE IF NOT EXISTS public.job_batches
(
    id character varying(255) COLLATE pg_catalog."default" NOT NULL,
    name character varying(255) COLLATE pg_catalog."default" NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text COLLATE pg_catalog."default" NOT NULL,
    options text COLLATE pg_catalog."default",
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer,
    CONSTRAINT job_batches_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN id
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN name
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN total_jobs
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN pending_jobs
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN failed_jobs
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN failed_job_ids
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN options
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN cancelled_at
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN created_at
    SET (pg_attver=37092424);

ALTER TABLE IF EXISTS public.job_batches
    ALTER COLUMN finished_at
    SET (pg_attver=37092424);

CREATE TABLE IF NOT EXISTS public.jobs
(
    id bigserial NOT NULL,
    queue character varying(255) COLLATE pg_catalog."default" NOT NULL,
    payload text COLLATE pg_catalog."default" NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL,
    CONSTRAINT jobs_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.jobs
    ALTER COLUMN id
    SET (pg_attver=37069936);

ALTER TABLE IF EXISTS public.jobs
    ALTER COLUMN queue
    SET (pg_attver=37069936);

ALTER TABLE IF EXISTS public.jobs
    ALTER COLUMN payload
    SET (pg_attver=37069936);

ALTER TABLE IF EXISTS public.jobs
    ALTER COLUMN attempts
    SET (pg_attver=37069936);

ALTER TABLE IF EXISTS public.jobs
    ALTER COLUMN reserved_at
    SET (pg_attver=37069936);

ALTER TABLE IF EXISTS public.jobs
    ALTER COLUMN available_at
    SET (pg_attver=37069936);

ALTER TABLE IF EXISTS public.jobs
    ALTER COLUMN created_at
    SET (pg_attver=37069936);

CREATE TABLE IF NOT EXISTS public.messages
(
    id bigserial NOT NULL,
    name character varying(255) COLLATE pg_catalog."default" NOT NULL,
    email character varying(255) COLLATE pg_catalog."default" NOT NULL,
    phone character varying(255) COLLATE pg_catalog."default",
    subject character varying(255) COLLATE pg_catalog."default",
    message text COLLATE pg_catalog."default" NOT NULL,
    is_read boolean NOT NULL DEFAULT false,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT messages_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN id
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN name
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN email
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN phone
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN subject
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN message
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN is_read
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN created_at
    SET (pg_attver=37336560);

ALTER TABLE IF EXISTS public.messages
    ALTER COLUMN updated_at
    SET (pg_attver=37336560);

CREATE TABLE IF NOT EXISTS public.migrations
(
    id serial NOT NULL,
    migration character varying(255) COLLATE pg_catalog."default" NOT NULL,
    batch integer NOT NULL,
    CONSTRAINT migrations_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.migrations
    ALTER COLUMN id
    SET (pg_attver=36842592);

ALTER TABLE IF EXISTS public.migrations
    ALTER COLUMN migration
    SET (pg_attver=36842592);

ALTER TABLE IF EXISTS public.migrations
    ALTER COLUMN batch
    SET (pg_attver=36842592);

CREATE TABLE IF NOT EXISTS public.password_reset_tokens
(
    email character varying(255) COLLATE pg_catalog."default" NOT NULL,
    token character varying(255) COLLATE pg_catalog."default" NOT NULL,
    created_at timestamp(0) without time zone,
    CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email)
);

ALTER TABLE IF EXISTS public.password_reset_tokens
    ALTER COLUMN email
    SET (pg_attver=36985632);

ALTER TABLE IF EXISTS public.password_reset_tokens
    ALTER COLUMN token
    SET (pg_attver=36985632);

ALTER TABLE IF EXISTS public.password_reset_tokens
    ALTER COLUMN created_at
    SET (pg_attver=36985632);

CREATE TABLE IF NOT EXISTS public.rooms
(
    id bigserial NOT NULL,
    hotel_id bigint NOT NULL,
    name character varying(255) COLLATE pg_catalog."default" NOT NULL,
    price numeric(10, 2) NOT NULL,
    description text COLLATE pg_catalog."default" NOT NULL,
    image character varying(255) COLLATE pg_catalog."default",
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT rooms_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN id
    SET (pg_attver=37261968);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN hotel_id
    SET (pg_attver=37261968);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN name
    SET (pg_attver=37261968);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN price
    SET (pg_attver=37261968);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN description
    SET (pg_attver=37261968);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN image
    SET (pg_attver=37261968);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN created_at
    SET (pg_attver=37261968);

ALTER TABLE IF EXISTS public.rooms
    ALTER COLUMN updated_at
    SET (pg_attver=37261968);

CREATE TABLE IF NOT EXISTS public.sessions
(
    id character varying(255) COLLATE pg_catalog."default" NOT NULL,
    user_id bigint,
    ip_address character varying(45) COLLATE pg_catalog."default",
    user_agent text COLLATE pg_catalog."default",
    payload text COLLATE pg_catalog."default" NOT NULL,
    last_activity integer NOT NULL,
    CONSTRAINT sessions_pkey PRIMARY KEY (id)
);

ALTER TABLE IF EXISTS public.sessions
    ALTER COLUMN id
    SET (pg_attver=37000400);

ALTER TABLE IF EXISTS public.sessions
    ALTER COLUMN user_id
    SET (pg_attver=37000400);

ALTER TABLE IF EXISTS public.sessions
    ALTER COLUMN ip_address
    SET (pg_attver=37000400);

ALTER TABLE IF EXISTS public.sessions
    ALTER COLUMN user_agent
    SET (pg_attver=37000400);

ALTER TABLE IF EXISTS public.sessions
    ALTER COLUMN payload
    SET (pg_attver=37000400);

ALTER TABLE IF EXISTS public.sessions
    ALTER COLUMN last_activity
    SET (pg_attver=37000400);

CREATE TABLE IF NOT EXISTS public.users
(
    id bigserial NOT NULL,
    name character varying(255) COLLATE pg_catalog."default" NOT NULL,
    email character varying(255) COLLATE pg_catalog."default" NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) COLLATE pg_catalog."default" NOT NULL,
    remember_token character varying(100) COLLATE pg_catalog."default",
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    is_admin boolean NOT NULL DEFAULT false,
    CONSTRAINT users_pkey PRIMARY KEY (id),
    CONSTRAINT users_email_unique UNIQUE (email)
);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN id
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN name
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN email
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN email_verified_at
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN password
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN remember_token
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN created_at
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN updated_at
    SET (pg_attver=36948880);

ALTER TABLE IF EXISTS public.users
    ALTER COLUMN is_admin
    SET (pg_attver=37148440);

ALTER TABLE IF EXISTS public.amenities
    ADD CONSTRAINT amenities_hotel_id_foreign FOREIGN KEY (hotel_id)
    REFERENCES public.hotels (id) MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE CASCADE;


ALTER TABLE IF EXISTS public.bookings
    ADD CONSTRAINT bookings_hotel_id_foreign FOREIGN KEY (hotel_id)
    REFERENCES public.hotels (id) MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE SET NULL;


ALTER TABLE IF EXISTS public.bookings
    ADD CONSTRAINT bookings_room_id_foreign FOREIGN KEY (room_id)
    REFERENCES public.rooms (id) MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE SET NULL;


ALTER TABLE IF EXISTS public.features
    ADD CONSTRAINT features_hotel_id_foreign FOREIGN KEY (hotel_id)
    REFERENCES public.hotels (id) MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE CASCADE;


ALTER TABLE IF EXISTS public.rooms
    ADD CONSTRAINT rooms_hotel_id_foreign FOREIGN KEY (hotel_id)
    REFERENCES public.hotels (id) MATCH SIMPLE
    ON UPDATE NO ACTION
    ON DELETE CASCADE;

END;