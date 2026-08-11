CREATE TABLE videos (
    video serial4 NOT NULL,
    lang int4 NOT NULL,
    fordate date NOT NULL,
    title varchar(1000) NOT NULL,
    "content" text NOT NULL,
    file int4 NULL,
    video_url varchar(500) NULL,
    hidden int2 NOT NULL DEFAULT '0'::smallint,
    usr int4 NULL,
    org int4 NULL,
    grp int4 NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    "_created" timestamp NOT NULL,
    "_updated" timestamp NOT NULL,
    "_status" varchar(20) NOT NULL DEFAULT 'draft'::character varying,
    site int4 NULL,
    CONSTRAINT videos_pkey PRIMARY KEY (video),
    CONSTRAINT fk_videos_video FOREIGN KEY (file) REFERENCES uploads(id),
    CONSTRAINT fk_videos_group FOREIGN KEY (grp) REFERENCES grps(grp),
    CONSTRAINT fk_videos_language FOREIGN KEY (lang) REFERENCES languages(lang),
    CONSTRAINT fk_videos_org FOREIGN KEY (org) REFERENCES organization(org),
    CONSTRAINT fk_videos_owner FOREIGN KEY (usr) REFERENCES users(usr),
    CONSTRAINT fk_videos_site FOREIGN KEY (site) REFERENCES sites(site) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE video_tags (
    video int4 NOT NULL,
    tag int4 NOT NULL,
    CONSTRAINT videos_tags_pkey PRIMARY KEY (video, tag),
    CONSTRAINT fk_videotags_video FOREIGN KEY (video) REFERENCES videos(video),
    CONSTRAINT fk_videotags_tag FOREIGN KEY (tag) REFERENCES tags(tag)
);
CREATE TABLE events (
    "event" serial4 NOT NULL,
    lang int4 NOT NULL,
    start_date timestamp NOT NULL,
    end_date timestamp NULL,
    title varchar(1000) NOT NULL,
    "content" text NOT NULL,
    organizer varchar(255) NULL,
    phone varchar(255) NULL,
    email varchar(255) NULL,
    address varchar(255) NULL,
    coordinates jsonb NULL,
    link varchar(500) NULL,
    video_url varchar(500) NULL,
    hidden int2 NOT NULL DEFAULT '0'::smallint,
    usr int4 NULL,
    org int4 NULL,
    "_created" timestamp NOT NULL,
    "_updated" timestamp NOT NULL,
    site int4 NULL,
    CONSTRAINT events_pkey PRIMARY KEY (event),
    CONSTRAINT fk_events_language FOREIGN KEY (lang) REFERENCES languages(lang),
    CONSTRAINT fk_events_org FOREIGN KEY (org) REFERENCES organization(org),
    CONSTRAINT fk_events_owner FOREIGN KEY (usr) REFERENCES users(usr),
    CONSTRAINT fk_events_site FOREIGN KEY (site) REFERENCES sites(site) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE event_files (
    event int4 NOT NULL,
    file int4 NOT NULL,
    pos int4 NOT NULL,
    CONSTRAINT event_files_pkey PRIMARY KEY (event, file),
    CONSTRAINT fk_eventfiles_event FOREIGN KEY (event) REFERENCES events(event),
    CONSTRAINT fk_eventfiles_file FOREIGN KEY (file) REFERENCES uploads(id)
);
CREATE TABLE event_tags (
    event int4 NOT NULL,
    tag int4 NOT NULL,
    CONSTRAINT event_tags_pkey PRIMARY KEY (event, tag),
    CONSTRAINT event_tags_events_fk FOREIGN KEY (event) REFERENCES events(event),
    CONSTRAINT event_tags_tags_fk FOREIGN KEY (tag) REFERENCES tags(tag)
);
CREATE TABLE event_images (
    event int4 NOT NULL,
    upload int4 NOT NULL,
    pos int4 NOT NULL,
    CONSTRAINT event_images_pkey PRIMARY KEY (event, upload),
    CONSTRAINT fk_eventimages_gallery FOREIGN KEY (event) REFERENCES events(event),
    CONSTRAINT fk_eventimages_image FOREIGN KEY (upload) REFERENCES uploads(id)
);
CREATE TABLE questions (
    id serial4 NOT NULL,
    lang int4 NOT NULL,
    question text NOT NULL,
    answer text NOT NULL,
    image int4 NULL,
    video_url varchar(500) NULL,
    button_text varchar(255) NULL,
    button_url varchar(500) NULL,
    hidden int2 NOT NULL DEFAULT '0'::smallint,
    usr int4 NULL,
    org int4 NULL,
    "_created" timestamp NOT NULL,
    "_updated" timestamp NOT NULL,
    site int4 NULL,
    pos int4 NOT NULL DEFAULT 1,
    CONSTRAINT question_pkey PRIMARY KEY (id),
    CONSTRAINT fk_questions_language FOREIGN KEY (lang) REFERENCES languages(lang),
    CONSTRAINT fk_questions_org FOREIGN KEY (org) REFERENCES organization(org),
    CONSTRAINT fk_questions_owner FOREIGN KEY (usr) REFERENCES users(usr),
    CONSTRAINT fk_questions_site FOREIGN KEY (site) REFERENCES sites(site) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_questions_uploads FOREIGN KEY (image) REFERENCES uploads(id)
);
CREATE TABLE question_tags (
    id int4 NOT NULL,
    tag int4 NOT NULL,
    CONSTRAINT question_tags_pkey PRIMARY KEY (id, tag),
    CONSTRAINT fk_questiontags_gallery FOREIGN KEY (id) REFERENCES questions(id),
    CONSTRAINT fk_questiontags_tag FOREIGN KEY (tag) REFERENCES tags(tag)
);
CREATE TABLE milestones (
    milestone serial4 NOT NULL,
    lang int4 NOT NULL,
    fordate date NOT NULL,
    title varchar(500) NOT NULL,
    organization varchar(255) NOT NULL,
    "content" text NOT NULL,
    hidden int2 NOT NULL DEFAULT '0'::smallint,
    usr int4 NULL,
    org int4 NULL,
    "_created" timestamp NOT NULL,
    "_updated" timestamp NOT NULL,
    site int4 NULL,
    CONSTRAINT milestones_pkey PRIMARY KEY (milestone),
    CONSTRAINT fk_milestones_language FOREIGN KEY (lang) REFERENCES languages(lang),
    CONSTRAINT fk_milestones_org FOREIGN KEY (org) REFERENCES organization(org),
    CONSTRAINT fk_milestones_owner FOREIGN KEY (usr) REFERENCES users(usr),
    CONSTRAINT fk_milestones_site FOREIGN KEY (site) REFERENCES sites(site) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE documents (
    "document" serial4 NOT NULL,
    lang int4 NOT NULL,
    title varchar(500) NOT NULL DEFAULT ''::character varying,
    file int4 NOT NULL,
    "content" text NOT NULL,
    top int2 NOT NULL DEFAULT 0,
    hidden int2 NOT NULL DEFAULT '0'::smallint,
    usr int4 NULL,
    org int4 NULL,
    site int4 NULL,
    "_created" timestamp NOT NULL,
    "_updated" timestamp NOT NULL,
    CONSTRAINT documents_pkey PRIMARY KEY (document),
    CONSTRAINT fk_documents_language FOREIGN KEY (lang) REFERENCES languages(lang),
    CONSTRAINT fk_documents_org FOREIGN KEY (org) REFERENCES organization(org),
    CONSTRAINT fk_documents_owner FOREIGN KEY (usr) REFERENCES users(usr),
    CONSTRAINT fk_eventfiles_file FOREIGN KEY (file) REFERENCES uploads(id),
    CONSTRAINT fk_documents_site FOREIGN KEY (site) REFERENCES sites(site) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE TABLE document_tags (
    document int4 NOT NULL,
    tag int4 NOT NULL,
    CONSTRAINT document_tags_pkey PRIMARY KEY (document, tag),
    CONSTRAINT fk_documenttags_document FOREIGN KEY (document) REFERENCES documents(document),
    CONSTRAINT fk_documenttags_tags FOREIGN KEY (tag) REFERENCES tags(tag)
);
CREATE TABLE news_images (
    news int4 NOT NULL,
    upload int4 NOT NULL,
    pos int4 NOT NULL,
    CONSTRAINT news_images_pkey PRIMARY KEY (news, upload),
    CONSTRAINT fk_newsimages_gallery FOREIGN KEY (news) REFERENCES news(news),
    CONSTRAINT fk_newsimages_image FOREIGN KEY (upload) REFERENCES uploads(id)
);
ALTER TABLE news ADD slug varchar(1000) NOT NULL;
CREATE TABLE news_documents (
    news int4 NOT NULL,
    upload int4 NOT NULL,
    pos int4 NOT NULL,
    CONSTRAINT news_documents_pkey PRIMARY KEY (news, upload),
    CONSTRAINT fk_newsdocuments_gallery FOREIGN KEY (news) REFERENCES news(news),
    CONSTRAINT fk_newsdocuments_image FOREIGN KEY (upload) REFERENCES uploads(id)
);
ALTER TABLE videos ADD poster int4 NULL;
ALTER TABLE videos ADD CONSTRAINT videos_uploads_fk FOREIGN KEY (poster) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT;
