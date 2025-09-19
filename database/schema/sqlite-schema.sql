CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "username_tag" varchar not null,
  "profile_pic" varchar
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" text not null,
  "queue" text not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE android_metadata(locale TEXT);
CREATE TABLE IF NOT EXISTS "post_votes"(
  "id" integer primary key autoincrement not null,
  "post_id" integer not null,
  "user_id" integer not null,
  "type" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("post_id") references "posts"("id") on delete cascade,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE UNIQUE INDEX "post_votes_post_id_user_id_unique" on "post_votes"(
  "post_id",
  "user_id"
);
CREATE TABLE IF NOT EXISTS "categories"(
  "id" integer primary key autoincrement not null,
  "parent_id" integer,
  "name" varchar not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("parent_id") references "categories"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "threads"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "title" text not null,
  "created_at" datetime,
  "updated_at" datetime,
  "category_id" integer,
  "slug" varchar,
  foreign key("user_id") references users("id") on delete cascade on update no action,
  foreign key("category_id") references "categories"("id") on delete set null
);
CREATE TABLE IF NOT EXISTS "posts"(
  "id" integer primary key autoincrement not null,
  "thread_id" integer not null,
  "user_id" integer not null,
  "content" text not null,
  "created_at" datetime,
  "updated_at" datetime,
  "likes" integer not null default('0'),
  "dislikes" integer not null default('0'),
  "reply_id" integer,
  "parent_post_id" integer,
  "attachments_count" integer not null default '0',
  "medias_count" integer not null default '0',
  foreign key("user_id") references users("id") on delete cascade on update no action,
  foreign key("thread_id") references threads("id") on delete cascade on update no action,
  foreign key("reply_id") references "posts"("id") on delete cascade
);
CREATE UNIQUE INDEX "users_username_tag_unique" on "users"("username_tag");
CREATE TABLE IF NOT EXISTS "attachments"(
  "id" integer primary key autoincrement not null,
  "post_id" integer,
  "user_id" integer not null,
  "file_name" varchar not null,
  "file_path" varchar not null,
  "file_type" varchar not null,
  "size" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("post_id") references "posts"("id") on delete cascade,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "medias"(
  "id" integer primary key autoincrement not null,
  "post_id" integer not null,
  "file_name" varchar not null,
  "format" varchar not null,
  "size" varchar,
  "mime_type" varchar,
  "path" varchar not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("post_id") references "posts"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "media"(
  "id" integer primary key autoincrement not null,
  "created_at" datetime,
  "updated_at" datetime
);

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2025_07_25_102823_create_posts_table',2);
INSERT INTO migrations VALUES(5,'2025_07_25_102823_create_threads_table',2);
INSERT INTO migrations VALUES(6,'2025_07_29_160141_add_likes_dislikes_to_posts_table',3);
INSERT INTO migrations VALUES(7,'2025_07_29_160157_add_category_to_threads_table',3);
INSERT INTO migrations VALUES(8,'2025_07_29_162625_create_post_votes_table',4);
INSERT INTO migrations VALUES(9,'2025_07_29_173726_create_categories_table',5);
INSERT INTO migrations VALUES(10,'2025_07_30_021320_update_category_column_in_threads_table',5);
INSERT INTO migrations VALUES(11,'2025_08_02_101340_add_reply_id_to_posts_table',6);
INSERT INTO migrations VALUES(12,'2025_08_06_144748_add_parent_post_id_to_posts_table',7);
INSERT INTO migrations VALUES(13,'2025_08_07_142340_add_username_tag_to_users_table',8);
INSERT INTO migrations VALUES(14,'2025_08_15_024853_create_attachments_table',9);
INSERT INTO migrations VALUES(15,'2025_08_15_030222_create_medias_table',10);
INSERT INTO migrations VALUES(16,'2025_08_15_030857_add_counts_to_posts_table',10);
INSERT INTO migrations VALUES(17,'2025_08_15_031100_create_media_table',10);
INSERT INTO migrations VALUES(18,'2025_09_02_024128_add_slug_to_threads_table',11);
INSERT INTO migrations VALUES(19,'2025_09_02_024831_add_slug_to_threads_table',12);
INSERT INTO migrations VALUES(20,'2025_09_13_125747_add_profile_pic_to_users_table',13);
