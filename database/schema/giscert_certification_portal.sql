-- GIS Certification Portal - standalone MySQL/MariaDB schema
-- Generated from Laravel migrations. Prefer: php artisan migrate --force
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

create table `users` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `email` varchar(255) not null, `phone` varchar(30) null, `company_name` varchar(255) null, `job_title` varchar(255) null, `locale` varchar(10) not null default 'id', `is_active` tinyint(1) not null default '1', `email_verified_at` timestamp null, `last_login_at` timestamp null, `password` varchar(255) not null, `remember_token` varchar(100) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `users` add unique `users_email_unique`(`email`);

alter table `users` add index `users_is_active_index`(`is_active`);

create table `password_reset_tokens` (`email` varchar(255) not null, `token` varchar(255) not null, `created_at` timestamp null, primary key (`email`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

create table `sessions` (`id` varchar(255) not null, `user_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `payload` longtext not null, `last_activity` int not null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `sessions` add index `sessions_user_id_index`(`user_id`);

alter table `sessions` add index `sessions_last_activity_index`(`last_activity`);

create table `roles` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(50) not null, `name` varchar(255) not null, `description` text null, `is_internal` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `roles` add unique `roles_code_unique`(`code`);

create table `permissions` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(100) not null, `name` varchar(255) not null, `group` varchar(60) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `permissions` add unique `permissions_code_unique`(`code`);

alter table `permissions` add index `permissions_group_index`(`group`);

create table `role_user` (`role_id` bigint unsigned not null, `user_id` bigint unsigned not null, primary key (`role_id`, `user_id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `role_user` add constraint `role_user_role_id_foreign` foreign key (`role_id`) references `roles` (`id`) on delete cascade;

alter table `role_user` add constraint `role_user_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;

create table `permission_role` (`permission_id` bigint unsigned not null, `role_id` bigint unsigned not null, primary key (`permission_id`, `role_id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `permission_role` add constraint `permission_role_permission_id_foreign` foreign key (`permission_id`) references `permissions` (`id`) on delete cascade;

alter table `permission_role` add constraint `permission_role_role_id_foreign` foreign key (`role_id`) references `roles` (`id`) on delete cascade;

create table `cache` (`key` varchar(255) not null, `value` mediumtext not null, `expiration` int not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

create table `cache_locks` (`key` varchar(255) not null, `owner` varchar(255) not null, `expiration` int not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

create table `jobs` (`id` bigint unsigned not null auto_increment primary key, `queue` varchar(255) not null, `payload` longtext not null, `attempts` tinyint unsigned not null, `reserved_at` int unsigned null, `available_at` int unsigned not null, `created_at` int unsigned not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `jobs` add index `jobs_queue_index`(`queue`);

create table `job_batches` (`id` varchar(255) not null, `name` varchar(255) not null, `total_jobs` int not null, `pending_jobs` int not null, `failed_jobs` int not null, `failed_job_ids` longtext not null, `options` mediumtext null, `cancelled_at` int null, `created_at` int not null, `finished_at` int null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

create table `failed_jobs` (`id` bigint unsigned not null auto_increment primary key, `uuid` varchar(255) not null, `connection` text not null, `queue` text not null, `payload` longtext not null, `exception` longtext not null, `failed_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `failed_jobs` add unique `failed_jobs_uuid_unique`(`uuid`);

create table `certification_schemes` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(40) not null, `slug` varchar(255) not null, `name` varchar(255) not null, `short_name` varchar(100) not null, `category` varchar(40) not null default 'management_system', `standard` varchar(255) null, `description` text null, `form_version` int unsigned not null default '1', `order_prefix` varchar(40) null, `review_template` varchar(40) not null default 'lssm', `is_active` tinyint(1) not null default '1', `sort_order` int unsigned not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `certification_schemes` add unique `certification_schemes_code_unique`(`code`);

alter table `certification_schemes` add unique `certification_schemes_slug_unique`(`slug`);

alter table `certification_schemes` add index `certification_schemes_category_index`(`category`);

alter table `certification_schemes` add index `certification_schemes_is_active_index`(`is_active`);

create table `scheme_sections` (`id` bigint unsigned not null auto_increment primary key, `certification_scheme_id` bigint unsigned not null, `code` varchar(80) not null, `title` varchar(255) not null, `description` text null, `icon` varchar(50) null, `sort_order` int unsigned not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `scheme_sections` add constraint `scheme_sections_certification_scheme_id_foreign` foreign key (`certification_scheme_id`) references `certification_schemes` (`id`) on delete cascade;

alter table `scheme_sections` add unique `scheme_section_code_unique`(`certification_scheme_id`, `code`);

create table `scheme_fields` (`id` bigint unsigned not null auto_increment primary key, `scheme_section_id` bigint unsigned not null, `code` varchar(100) not null, `label` varchar(255) not null, `type` varchar(30) not null default 'text', `placeholder` varchar(255) null, `help_text` text null, `unit` varchar(30) null, `is_required` tinyint(1) not null default '0', `is_repeatable` tinyint(1) not null default '0', `validation_rules` json null, `conditional_rules` json null, `options_source` varchar(255) null, `sort_order` int unsigned not null default '0', `version` int unsigned not null default '1', `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `scheme_fields` add constraint `scheme_fields_scheme_section_id_foreign` foreign key (`scheme_section_id`) references `scheme_sections` (`id`) on delete cascade;

alter table `scheme_fields` add unique `scheme_field_code_unique`(`scheme_section_id`, `code`);

alter table `scheme_fields` add index `scheme_fields_code_index`(`code`);

create table `scheme_field_options` (`id` bigint unsigned not null auto_increment primary key, `scheme_field_id` bigint unsigned not null, `value` varchar(255) not null, `label` varchar(255) not null, `sort_order` int unsigned not null default '0', `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `scheme_field_options` add constraint `scheme_field_options_scheme_field_id_foreign` foreign key (`scheme_field_id`) references `scheme_fields` (`id`) on delete cascade;

create table `scheme_required_documents` (`id` bigint unsigned not null auto_increment primary key, `certification_scheme_id` bigint unsigned not null, `code` varchar(100) not null, `name` varchar(255) not null, `description` text null, `requirement` varchar(20) not null default 'required', `conditional_rules` json null, `allowed_extensions` json null, `max_size_mb` int unsigned not null default '20', `review_group` varchar(30) not null default 'administration', `sort_order` int unsigned not null default '0', `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `scheme_required_documents` add constraint `scheme_required_documents_certification_scheme_id_foreign` foreign key (`certification_scheme_id`) references `certification_schemes` (`id`) on delete cascade;

alter table `scheme_required_documents` add unique `scheme_document_code_unique`(`certification_scheme_id`, `code`);

create table `sni_product_master` (`id` bigint unsigned not null auto_increment primary key, `product_code` varchar(255) not null, `product_name` varchar(255) not null, `category` varchar(255) null, `sni_number` varchar(255) null, `certification_system` varchar(255) not null default 'System 5', `metadata` json null, `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `sni_product_master` add unique `sni_product_master_product_code_unique`(`product_code`);

alter table `sni_product_master` add index `sni_product_master_is_active_index`(`is_active`);

create table `sni_product_document_rules` (`id` bigint unsigned not null auto_increment primary key, `sni_product_master_id` bigint unsigned not null, `document_code` varchar(255) not null, `document_name` varchar(255) not null, `is_required` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `sni_product_document_rules` add constraint `sni_product_document_rules_sni_product_master_id_foreign` foreign key (`sni_product_master_id`) references `sni_product_master` (`id`) on delete cascade;

create table `form_configuration_versions` (`id` bigint unsigned not null auto_increment primary key, `certification_scheme_id` bigint unsigned not null, `version` int unsigned not null, `snapshot` json not null, `published_by` bigint unsigned null, `published_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `form_configuration_versions` add constraint `form_configuration_versions_certification_scheme_id_foreign` foreign key (`certification_scheme_id`) references `certification_schemes` (`id`) on delete cascade;

alter table `form_configuration_versions` add constraint `form_configuration_versions_published_by_foreign` foreign key (`published_by`) references `users` (`id`) on delete set null;

alter table `form_configuration_versions` add unique `scheme_form_version_unique`(`certification_scheme_id`, `version`);

create table `applications` (`id` bigint unsigned not null auto_increment primary key, `uuid` char(36) not null, `order_number` varchar(255) null, `client_id` bigint unsigned not null, `certification_scheme_id` bigint unsigned not null, `form_version` int unsigned not null default '1', `form_snapshot` json null, `status` varchar(60) not null default 'draft', `current_step` varchar(80) not null default 'application_form', `company_name` varchar(255) not null, `applicant_name` varchar(255) null, `contact_email` varchar(255) not null, `contact_phone` varchar(30) null, `order_date` date null, `submitted_at` timestamp null, `approved_at` timestamp null, `completed_at` timestamp null, `locked_at` timestamp null, `assigned_admin_id` bigint unsigned null, `created_by` bigint unsigned null, `updated_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `applications` add constraint `applications_client_id_foreign` foreign key (`client_id`) references `users` (`id`) on delete cascade;

alter table `applications` add constraint `applications_certification_scheme_id_foreign` foreign key (`certification_scheme_id`) references `certification_schemes` (`id`) on delete restrict;

alter table `applications` add constraint `applications_assigned_admin_id_foreign` foreign key (`assigned_admin_id`) references `users` (`id`) on delete set null;

alter table `applications` add constraint `applications_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;

alter table `applications` add constraint `applications_updated_by_foreign` foreign key (`updated_by`) references `users` (`id`) on delete set null;

alter table `applications` add index `applications_client_id_status_index`(`client_id`, `status`);

alter table `applications` add unique `applications_uuid_unique`(`uuid`);

alter table `applications` add unique `applications_order_number_unique`(`order_number`);

alter table `applications` add index `applications_status_index`(`status`);

create table `application_values` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `scheme_field_id` bigint unsigned null, `field_code` varchar(100) not null, `value_text` longtext null, `value_json` json null, `field_label_snapshot` varchar(255) null, `field_type_snapshot` varchar(30) null, `updated_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_values` add constraint `application_values_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `application_values` add constraint `application_values_scheme_field_id_foreign` foreign key (`scheme_field_id`) references `scheme_fields` (`id`) on delete set null;

alter table `application_values` add constraint `application_values_updated_by_foreign` foreign key (`updated_by`) references `users` (`id`) on delete set null;

alter table `application_values` add unique `application_values_application_id_field_code_unique`(`application_id`, `field_code`);

create table `application_repeatable_rows` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `group_code` varchar(100) not null, `row_uuid` char(36) not null, `data` json not null, `sort_order` int unsigned not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_repeatable_rows` add constraint `application_repeatable_rows_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `application_repeatable_rows` add unique `application_repeatable_rows_application_id_row_uuid_unique`(`application_id`, `row_uuid`);

alter table `application_repeatable_rows` add index `application_repeatable_rows_application_id_group_code_index`(`application_id`, `group_code`);

create table `application_documents` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `scheme_required_document_id` bigint unsigned null, `document_code` varchar(100) not null, `document_name` varchar(255) not null, `review_status` varchar(30) not null default 'pending', `review_note` text null, `reviewed_by` bigint unsigned null, `reviewed_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_documents` add constraint `application_documents_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `application_documents` add constraint `application_documents_scheme_required_document_id_foreign` foreign key (`scheme_required_document_id`) references `scheme_required_documents` (`id`) on delete set null;

alter table `application_documents` add constraint `application_documents_reviewed_by_foreign` foreign key (`reviewed_by`) references `users` (`id`) on delete set null;

alter table `application_documents` add unique `application_documents_application_id_document_code_unique`(`application_id`, `document_code`);

create table `application_document_versions` (`id` bigint unsigned not null auto_increment primary key, `application_document_id` bigint unsigned not null, `version` int unsigned not null, `original_name` varchar(255) not null, `stored_name` varchar(255) not null, `file_path` varchar(255) not null, `mime_type` varchar(120) not null, `extension` varchar(12) not null, `size_bytes` bigint unsigned not null, `checksum_sha256` varchar(64) not null, `is_current` tinyint(1) not null default '1', `uploaded_by` bigint unsigned null, `archived_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_document_versions` add constraint `application_document_versions_application_document_id_foreign` foreign key (`application_document_id`) references `application_documents` (`id`) on delete cascade;

alter table `application_document_versions` add constraint `application_document_versions_uploaded_by_foreign` foreign key (`uploaded_by`) references `users` (`id`) on delete set null;

alter table `application_document_versions` add unique `document_version_unique`(`application_document_id`, `version`);

alter table `application_document_versions` add index `application_document_versions_is_current_index`(`is_current`);

create table `application_reviews` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `review_type` varchar(30) not null default 'administration', `round` int unsigned not null default '1', `status` varchar(30) not null default 'in_progress', `notes` longtext null, `rejection_reason` longtext null, `action_date` date null, `signed_name` varchar(255) null, `signature_path` varchar(255) null, `reviewed_by` bigint unsigned null, `completed_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_reviews` add constraint `application_reviews_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `application_reviews` add constraint `application_reviews_reviewed_by_foreign` foreign key (`reviewed_by`) references `users` (`id`) on delete set null;

alter table `application_reviews` add index `application_reviews_application_id_review_type_index`(`application_id`, `review_type`);

create table `review_form_items` (`id` bigint unsigned not null auto_increment primary key, `application_review_id` bigint unsigned not null, `item_type` varchar(30) not null, `item_code` varchar(100) not null, `item_label` varchar(255) not null, `presence_status` varchar(30) null, `review_status` varchar(30) not null default 'pending', `notes` text null, `sort_order` int unsigned not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `review_form_items` add constraint `review_form_items_application_review_id_foreign` foreign key (`application_review_id`) references `application_reviews` (`id`) on delete cascade;

alter table `review_form_items` add unique `review_item_unique`(`application_review_id`, `item_type`, `item_code`);

create table `application_revision_items` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `revision_round` int unsigned not null default '1', `target_type` varchar(30) not null, `target_code` varchar(100) not null, `target_label` varchar(255) not null, `revision_note` text not null, `due_date` date null, `status` varchar(30) not null default 'open', `requested_by` bigint unsigned null, `resolved_by` bigint unsigned null, `resolved_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_revision_items` add constraint `application_revision_items_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `application_revision_items` add constraint `application_revision_items_requested_by_foreign` foreign key (`requested_by`) references `users` (`id`) on delete set null;

alter table `application_revision_items` add constraint `application_revision_items_resolved_by_foreign` foreign key (`resolved_by`) references `users` (`id`) on delete set null;

alter table `application_revision_items` add index `application_revision_items_status_index`(`status`);

create table `application_status_history` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `from_status` varchar(60) null, `to_status` varchar(60) not null, `action` varchar(100) not null, `notes` text null, `action_date` datetime not null, `system_recorded_at` datetime not null, `performed_by` bigint unsigned null, `metadata` json null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_status_history` add constraint `application_status_history_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `application_status_history` add constraint `application_status_history_performed_by_foreign` foreign key (`performed_by`) references `users` (`id`) on delete set null;

alter table `application_status_history` add index `application_status_history_application_id_action_date_index`(`application_id`, `action_date`);

create table `generated_pdfs` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `document_type` varchar(50) not null, `template_code` varchar(50) not null, `template_version` int unsigned not null default '1', `document_version` int unsigned not null default '1', `file_path` varchar(255) not null, `checksum_sha256` varchar(64) not null, `source_snapshot` json null, `generated_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `generated_pdfs` add constraint `generated_pdfs_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `generated_pdfs` add constraint `generated_pdfs_generated_by_foreign` foreign key (`generated_by`) references `users` (`id`) on delete set null;

create table `workflow_templates` (`id` bigint unsigned not null auto_increment primary key, `certification_scheme_id` bigint unsigned not null, `name` varchar(255) not null, `version` int unsigned not null default '1', `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `workflow_templates` add constraint `workflow_templates_certification_scheme_id_foreign` foreign key (`certification_scheme_id`) references `certification_schemes` (`id`) on delete cascade;

create table `workflow_steps` (`id` bigint unsigned not null auto_increment primary key, `workflow_template_id` bigint unsigned not null, `code` varchar(80) not null, `name` varchar(255) not null, `role_code` varchar(50) null, `sort_order` int unsigned not null default '0', `is_required` tinyint(1) not null default '1', `is_skippable` tinyint(1) not null default '0', `sla_days` int unsigned null, `entry_rules` json null, `completion_rules` json null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `workflow_steps` add constraint `workflow_steps_workflow_template_id_foreign` foreign key (`workflow_template_id`) references `workflow_templates` (`id`) on delete cascade;

alter table `workflow_steps` add unique `workflow_step_code_unique`(`workflow_template_id`, `code`);

create table `application_workflow_steps` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `workflow_step_id` bigint unsigned not null, `status` varchar(30) not null default 'locked', `opened_at` datetime null, `due_at` datetime null, `completed_at` datetime null, `assigned_to` bigint unsigned null, `skip_reason` text null, `skipped_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `application_workflow_steps` add constraint `application_workflow_steps_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `application_workflow_steps` add constraint `application_workflow_steps_workflow_step_id_foreign` foreign key (`workflow_step_id`) references `workflow_steps` (`id`) on delete restrict;

alter table `application_workflow_steps` add constraint `application_workflow_steps_assigned_to_foreign` foreign key (`assigned_to`) references `users` (`id`) on delete set null;

alter table `application_workflow_steps` add constraint `application_workflow_steps_skipped_by_foreign` foreign key (`skipped_by`) references `users` (`id`) on delete set null;

alter table `application_workflow_steps` add unique `application_workflow_steps_application_id_workflow_step_id_unique`(`application_id`, `workflow_step_id`);

alter table `application_workflow_steps` add index `application_workflow_steps_status_index`(`status`);

create table `stage_actions` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `application_workflow_step_id` bigint unsigned null, `action_code` varchar(80) not null, `status` varchar(30) null, `action_date` datetime not null, `notes` text null, `metadata` json null, `performed_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `stage_actions` add constraint `stage_actions_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `stage_actions` add constraint `stage_actions_application_workflow_step_id_foreign` foreign key (`application_workflow_step_id`) references `application_workflow_steps` (`id`) on delete set null;

alter table `stage_actions` add constraint `stage_actions_performed_by_foreign` foreign key (`performed_by`) references `users` (`id`) on delete set null;

create table `invoices` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `invoice_number` varchar(255) not null, `amount` decimal(18, 2) not null default '0', `currency` varchar(3) not null default 'IDR', `invoice_date` date not null, `due_date` date null, `payment_status` varchar(30) not null default 'unpaid', `current_milestone` tinyint unsigned not null default '0', `file_path` varchar(255) null, `notes` text null, `created_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `invoices` add constraint `invoices_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `invoices` add constraint `invoices_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;

alter table `invoices` add unique `invoices_invoice_number_unique`(`invoice_number`);

alter table `invoices` add index `invoices_payment_status_index`(`payment_status`);

create table `invoice_payments` (`id` bigint unsigned not null auto_increment primary key, `invoice_id` bigint unsigned not null, `milestone` tinyint unsigned not null default '1', `amount` decimal(18, 2) not null, `payment_date` date not null, `status` varchar(30) not null default 'verified', `proof_path` varchar(255) null, `notes` text null, `recorded_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `invoice_payments` add constraint `invoice_payments_invoice_id_foreign` foreign key (`invoice_id`) references `invoices` (`id`) on delete cascade;

alter table `invoice_payments` add constraint `invoice_payments_recorded_by_foreign` foreign key (`recorded_by`) references `users` (`id`) on delete set null;

create table `payment_status_history` (`id` bigint unsigned not null auto_increment primary key, `invoice_id` bigint unsigned not null, `from_status` varchar(30) null, `to_status` varchar(30) not null, `milestone` tinyint unsigned not null default '0', `action_date` datetime not null, `notes` text null, `performed_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `payment_status_history` add constraint `payment_status_history_invoice_id_foreign` foreign key (`invoice_id`) references `invoices` (`id`) on delete cascade;

alter table `payment_status_history` add constraint `payment_status_history_performed_by_foreign` foreign key (`performed_by`) references `users` (`id`) on delete set null;

create table `order_number_sequences` (`id` bigint unsigned not null auto_increment primary key, `certification_scheme_id` bigint unsigned not null, `year` int unsigned not null, `month` tinyint unsigned not null default '0', `last_number` bigint unsigned not null default '0', `format_pattern` varchar(255) not null default '{SEQ}/{PREFIX}/{ROMAN_MONTH}/{YYYY}', `padding` tinyint unsigned not null default '3', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `order_number_sequences` add constraint `order_number_sequences_certification_scheme_id_foreign` foreign key (`certification_scheme_id`) references `certification_schemes` (`id`) on delete cascade;

alter table `order_number_sequences` add unique `order_sequence_unique`(`certification_scheme_id`, `year`, `month`);

create table `audit_assignments` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `auditor_id` bigint unsigned not null, `assignment_role` varchar(20) not null default 'A', `stage_code` varchar(30) not null default 'all', `assigned_date` date not null, `status` varchar(30) not null default 'assigned', `assigned_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `audit_assignments` add constraint `audit_assignments_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `audit_assignments` add constraint `audit_assignments_auditor_id_foreign` foreign key (`auditor_id`) references `users` (`id`) on delete restrict;

alter table `audit_assignments` add constraint `audit_assignments_assigned_by_foreign` foreign key (`assigned_by`) references `users` (`id`) on delete set null;

alter table `audit_assignments` add unique `audit_assignment_unique`(`application_id`, `auditor_id`, `stage_code`);

create table `audit_stages` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `stage_code` varchar(30) not null, `status` varchar(30) not null default 'pending', `audit_date` date null, `mandays` decimal(7, 2) null, `auditor_team` text null, `summary` longtext null, `skip_reason` text null, `action_date` date null, `updated_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `audit_stages` add constraint `audit_stages_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `audit_stages` add constraint `audit_stages_updated_by_foreign` foreign key (`updated_by`) references `users` (`id`) on delete set null;

alter table `audit_stages` add unique `audit_stages_application_id_stage_code_unique`(`application_id`, `stage_code`);

alter table `audit_stages` add index `audit_stages_status_index`(`status`);

create table `audit_stage_files` (`id` bigint unsigned not null auto_increment primary key, `audit_stage_id` bigint unsigned not null, `file_type` varchar(50) not null default 'report', `original_name` varchar(255) not null, `file_path` varchar(255) not null, `mime_type` varchar(120) not null, `size_bytes` bigint unsigned not null, `checksum_sha256` varchar(64) not null, `uploaded_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `audit_stage_files` add constraint `audit_stage_files_audit_stage_id_foreign` foreign key (`audit_stage_id`) references `audit_stages` (`id`) on delete cascade;

alter table `audit_stage_files` add constraint `audit_stage_files_uploaded_by_foreign` foreign key (`uploaded_by`) references `users` (`id`) on delete set null;

create table `audit_notes` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `audit_stage_id` bigint unsigned null, `note` text not null, `is_client_visible` tinyint(1) not null default '0', `created_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `audit_notes` add constraint `audit_notes_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `audit_notes` add constraint `audit_notes_audit_stage_id_foreign` foreign key (`audit_stage_id`) references `audit_stages` (`id`) on delete cascade;

alter table `audit_notes` add constraint `audit_notes_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;

create table `findings` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `audit_stage_id` bigint unsigned null, `finding_number` varchar(60) not null, `finding_type` varchar(30) not null default 'minor', `clause_reference` varchar(255) null, `description` longtext not null, `due_date` date null, `status` varchar(30) not null default 'open', `created_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `findings` add constraint `findings_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `findings` add constraint `findings_audit_stage_id_foreign` foreign key (`audit_stage_id`) references `audit_stages` (`id`) on delete set null;

alter table `findings` add constraint `findings_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;

alter table `findings` add unique `findings_application_id_finding_number_unique`(`application_id`, `finding_number`);

alter table `findings` add index `findings_status_index`(`status`);

create table `corrective_actions` (`id` bigint unsigned not null auto_increment primary key, `finding_id` bigint unsigned not null, `revision` int unsigned not null default '1', `root_cause` longtext null, `correction` longtext null, `corrective_action` longtext null, `implementation_date` date null, `status` varchar(30) not null default 'draft', `submitted_by` bigint unsigned null, `submitted_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `corrective_actions` add constraint `corrective_actions_finding_id_foreign` foreign key (`finding_id`) references `findings` (`id`) on delete cascade;

alter table `corrective_actions` add constraint `corrective_actions_submitted_by_foreign` foreign key (`submitted_by`) references `users` (`id`) on delete set null;

alter table `corrective_actions` add index `corrective_actions_status_index`(`status`);

create table `corrective_action_files` (`id` bigint unsigned not null auto_increment primary key, `corrective_action_id` bigint unsigned not null, `original_name` varchar(255) not null, `file_path` varchar(255) not null, `mime_type` varchar(120) not null, `size_bytes` bigint unsigned not null, `checksum_sha256` varchar(64) not null, `uploaded_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `corrective_action_files` add constraint `corrective_action_files_corrective_action_id_foreign` foreign key (`corrective_action_id`) references `corrective_actions` (`id`) on delete cascade;

alter table `corrective_action_files` add constraint `corrective_action_files_uploaded_by_foreign` foreign key (`uploaded_by`) references `users` (`id`) on delete set null;

create table `corrective_action_reviews` (`id` bigint unsigned not null auto_increment primary key, `corrective_action_id` bigint unsigned not null, `status` varchar(30) not null, `notes` longtext null, `action_date` date not null, `reviewed_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `corrective_action_reviews` add constraint `corrective_action_reviews_corrective_action_id_foreign` foreign key (`corrective_action_id`) references `corrective_actions` (`id`) on delete cascade;

alter table `corrective_action_reviews` add constraint `corrective_action_reviews_reviewed_by_foreign` foreign key (`reviewed_by`) references `users` (`id`) on delete set null;

create table `certificate_drafts` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `version` int unsigned not null default '1', `original_name` varchar(255) not null, `file_path` varchar(255) not null, `checksum_sha256` varchar(64) not null, `status` varchar(30) not null default 'draft', `notes` text null, `uploaded_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `certificate_drafts` add constraint `certificate_drafts_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `certificate_drafts` add constraint `certificate_drafts_uploaded_by_foreign` foreign key (`uploaded_by`) references `users` (`id`) on delete set null;

alter table `certificate_drafts` add unique `certificate_drafts_application_id_version_unique`(`application_id`, `version`);

create table `certificate_finals` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `certificate_number` varchar(255) not null, `original_name` varchar(255) not null, `file_path` varchar(255) not null, `checksum_sha256` varchar(64) not null, `issued_date` date not null, `expiry_date` date null, `status` varchar(30) not null default 'released', `uploaded_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `certificate_finals` add constraint `certificate_finals_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `certificate_finals` add constraint `certificate_finals_uploaded_by_foreign` foreign key (`uploaded_by`) references `users` (`id`) on delete set null;

alter table `certificate_finals` add unique `certificate_finals_certificate_number_unique`(`certificate_number`);

alter table `certificate_finals` add index `certificate_finals_status_index`(`status`);

create table `certificate_share_links` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `certificate_draft_id` bigint unsigned null, `certificate_final_id` bigint unsigned null, `link_type` varchar(20) not null, `token_hash` varchar(64) not null, `password_hash` varchar(255) null, `expires_at` datetime not null, `is_active` tinyint(1) not null default '1', `max_access` int unsigned null, `access_count` int unsigned not null default '0', `created_by` bigint unsigned null, `revoked_at` timestamp null, `revoked_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `certificate_share_links` add constraint `certificate_share_links_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `certificate_share_links` add constraint `certificate_share_links_certificate_draft_id_foreign` foreign key (`certificate_draft_id`) references `certificate_drafts` (`id`) on delete cascade;

alter table `certificate_share_links` add constraint `certificate_share_links_certificate_final_id_foreign` foreign key (`certificate_final_id`) references `certificate_finals` (`id`) on delete cascade;

alter table `certificate_share_links` add constraint `certificate_share_links_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;

alter table `certificate_share_links` add constraint `certificate_share_links_revoked_by_foreign` foreign key (`revoked_by`) references `users` (`id`) on delete set null;

alter table `certificate_share_links` add unique `certificate_share_links_token_hash_unique`(`token_hash`);

alter table `certificate_share_links` add index `certificate_share_links_is_active_index`(`is_active`);

create table `certificate_access_logs` (`id` bigint unsigned not null auto_increment primary key, `certificate_share_link_id` bigint unsigned not null, `user_id` bigint unsigned null, `email` varchar(255) null, `ip_address` varchar(45) null, `user_agent` text null, `action` varchar(30) not null default 'preview', `is_success` tinyint(1) not null default '1', `failure_reason` varchar(255) null, `accessed_at` timestamp not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `certificate_access_logs` add constraint `certificate_access_logs_certificate_share_link_id_foreign` foreign key (`certificate_share_link_id`) references `certificate_share_links` (`id`) on delete cascade;

alter table `certificate_access_logs` add constraint `certificate_access_logs_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;

create table `certificate_download_logs` (`id` bigint unsigned not null auto_increment primary key, `certificate_final_id` bigint unsigned not null, `certificate_share_link_id` bigint unsigned null, `user_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `downloaded_at` timestamp not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `certificate_download_logs` add constraint `certificate_download_logs_certificate_final_id_foreign` foreign key (`certificate_final_id`) references `certificate_finals` (`id`) on delete cascade;

alter table `certificate_download_logs` add constraint `certificate_download_logs_certificate_share_link_id_foreign` foreign key (`certificate_share_link_id`) references `certificate_share_links` (`id`) on delete set null;

alter table `certificate_download_logs` add constraint `certificate_download_logs_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;

create table `notifications` (`id` char(36) not null, `user_id` bigint unsigned not null, `type` varchar(80) not null, `title` varchar(255) not null, `message` text not null, `action_url` varchar(255) null, `data` json null, `read_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `notifications` add constraint `notifications_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;

alter table `notifications` add index `notifications_user_id_read_at_index`(`user_id`, `read_at`);

create table `activity_logs` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned null, `event` varchar(100) not null, `subject_type` varchar(255) null, `subject_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `old_values` json null, `new_values` json null, `metadata` json null, `occurred_at` timestamp not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `activity_logs` add constraint `activity_logs_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;

alter table `activity_logs` add index `activity_logs_subject_type_subject_id_index`(`subject_type`, `subject_id`);

alter table `activity_logs` add index `activity_logs_event_occurred_at_index`(`event`, `occurred_at`);

create table `file_access_logs` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned null, `file_category` varchar(50) not null, `file_record_id` bigint unsigned null, `action` varchar(30) not null, `ip_address` varchar(45) null, `user_agent` text null, `is_allowed` tinyint(1) not null default '1', `accessed_at` timestamp not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `file_access_logs` add constraint `file_access_logs_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;

create table `login_logs` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned null, `email` varchar(255) not null, `ip_address` varchar(45) null, `user_agent` text null, `is_success` tinyint(1) not null, `failure_reason` varchar(255) null, `attempted_at` timestamp not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `login_logs` add constraint `login_logs_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;

create table `system_settings` (`id` bigint unsigned not null auto_increment primary key, `key` varchar(255) not null, `value` longtext null, `type` varchar(20) not null default 'string', `group` varchar(50) not null default 'general', `is_public` tinyint(1) not null default '0', `updated_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `system_settings` add constraint `system_settings_updated_by_foreign` foreign key (`updated_by`) references `users` (`id`) on delete set null;

alter table `system_settings` add unique `system_settings_key_unique`(`key`);

create table `surveillance_schedules` (`id` bigint unsigned not null auto_increment primary key, `application_id` bigint unsigned not null, `certificate_final_id` bigint unsigned null, `cycle` tinyint unsigned not null, `planned_date` date not null, `scheduled_date` date null, `actual_date` date null, `status` varchar(30) not null default 'planned', `calculation_source` varchar(40) not null default 'rule_assisted', `formula_version` varchar(30) not null default 'GIS-SURV-1.0', `calculation_snapshot` json null, `notes` text null, `created_by` bigint unsigned null, `updated_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

alter table `surveillance_schedules` add constraint `surveillance_schedules_application_id_foreign` foreign key (`application_id`) references `applications` (`id`) on delete cascade;

alter table `surveillance_schedules` add constraint `surveillance_schedules_certificate_final_id_foreign` foreign key (`certificate_final_id`) references `certificate_finals` (`id`) on delete set null;

alter table `surveillance_schedules` add constraint `surveillance_schedules_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;

alter table `surveillance_schedules` add constraint `surveillance_schedules_updated_by_foreign` foreign key (`updated_by`) references `users` (`id`) on delete set null;

alter table `surveillance_schedules` add unique `surveillance_schedules_application_id_cycle_unique`(`application_id`, `cycle`);

alter table `surveillance_schedules` add index `surveillance_schedules_status_index`(`status`);
SET FOREIGN_KEY_CHECKS=1;
