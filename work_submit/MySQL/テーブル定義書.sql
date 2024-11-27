CREATE TABLE contact_info  (
    id int auto_increment primary key,
    name char(30) not null,
    age int(1) not null,
    gender int(1) not null,
    question text not null,
    display_flg boolean not null,
    request text);
                            