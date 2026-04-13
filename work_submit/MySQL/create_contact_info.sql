create table contact_info (
    id INTEGER auto_increment not null,
    name varchar(30) not null,
    age INTEGER(1) not null,
    gender INTEGER(1) not null,
    question text not null,
    display_flg boolean not null,
    request text,
    PRIMARY KEY (id)
);