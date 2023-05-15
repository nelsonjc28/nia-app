INSERT INTO `resources` (`id`, `name`, `state_id`, `created_at`, `updated_at`) VALUES (1,'Recursos Guía y Asistente CI',1, NULL, NULL);
INSERT INTO `resources` (`id`, `name`, `state_id`, `created_at`, `updated_at`) VALUES (3,'Recursos Guía y Asistente CN',1, NULL, NULL);
INSERT INTO
    `images` (
        `id`,
        `image`,
        `imageable_id`,
        `imageable_type`,
        `type`
    )
VALUES (
        NULL,
        '1656047890.jpeg',
        1,
        'App\\Models\\Resource',
        'image'
    );
    INSERT INTO
    `images` (
        `id`,
        `image`,
        `imageable_id`,
        `imageable_type`,
        `type`
    )
VALUES (
        NULL,
        '1656048064.jpeg',
        3,
        'App\\Models\\Resource',
        'image'
    );

INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,4);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,4);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,5);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,5);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,6);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,8);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,10);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,14);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,16);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,26);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,36);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,42);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,42);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,45);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,49);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,64);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,56);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,57);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,57);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,78);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,84);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,98);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,99);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,100);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,109);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,111);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,113);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (3,119);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,127);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,132);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,144);
INSERT INTO `resource_user` (`resource_id`, `user_id`) VALUES (1,172);

INSERT INTO `course_resource` (`resource_id`, `course_id`, `created_at`, `updated_at`) VALUES (1,17,NULL, NULL);
INSERT INTO `course_resource` (`resource_id`, `course_id`, `created_at`, `updated_at`) VALUES (3,61,NULL, NULL);
