CREATE TABLE login(
	id int NOT null PRIMARY KEY AUTO_INCREMENT,
    nivel_de_acesso int not null,
    login varchar(50) NOT null,
    senha varchar(50) not null,
    acesso boolean NOT null DEFAULT 1
);

CREATE TABLE clientes(
	id int NOT null PRIMARY KEY AUTO_INCREMENT,
    
    nome varchar(50) not null,
    tel int NOT null,
    email varchar(50) not null,
    processo int not null
);

CREATE TABLE funcionarios(
    
	id int NOT null PRIMARY KEY AUTO_INCREMENT,
    
    nome varchar(50) not null,
    tel int NOT null,
    email varchar(50) not null,
    acesso boolean NOT null DEFAULT 1
    
);

CREATE TABLE advogados(
	id int NOT null PRIMARY KEY AUTO_INCREMENT,
    
    nome varchar(50) not null,
    oab int not null,
    tel int NOT null,
    email varchar(50) not null,
    acesso boolean NOT null DEFAULT 1
);

CREATE TABLE processos(
	id int NOT null PRIMARY KEY AUTO_INCREMENT,

    numero_do_processo int not null,
    classe_processual varchar(100) not null,
    formato_do_processo varchar(50) not null,
    tribunal varchar(100) not null,
    grau varchar(50) not null,
    dat_de_ajuizamento varchar(250) not null,
    ultima_atualização varchar(250) not null

);
