
CREATE DATABASE BD_Escola;
USE BD_Escola;

CREATE TABLE Professor(
Cod_professor INT Primary Key AUTO_INCREMENT,
Nome_professor Varchar(80)
);


CREATE TABLE Turma(
Cod_turma INT Primary key AUTO_INCREMENT,
Nome_turma Varchar(50),
Cod_professor INT,
FOREIGN KEY (Cod_professor) REFERENCES Professor(Cod_professor)
);

CREATE TABLE Aluno(
Matricula INT Primary Key AUTO_INCREMENT,
Nome_aluno Varchar(50),
Data_nascimento Date,
Endereco Varchar(80),
Cod_turma INT,
FOREIGN KEY (Cod_turma) REFERENCES Turma(Cod_turma)
);

CREATE TABLE Usuario (
    Id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    Login VARCHAR(50) NOT NULL,
    Senha VARCHAR(50) NOT NULL
);

INSERT INTO Usuario (Login, Senha)
VALUES ('admin', '123');



-- Massa de dados

INSERT INTO Professor (Nome_professor)
VALUES ('Sandra Carrão'),
       ('Marcelo Tavares'),
       ('Paulo Tristão');



INSERT INTO Turma (Nome_turma, Cod_professor)
VALUES ('HT-IPI-02-T-25', 2),
       ('HT-SIS-01-T-25', 3),
       ('HT-SIS-02-M-25', 3);


INSERT INTO Aluno (Nome_aluno, Data_nascimento, Endereco, Cod_turma)
VALUES ('Paula Trajano', '2001-06-11', 'Rua Minduri, 320 - Santa Inê', 1);

INSERT INTO Aluno (Nome_aluno, Data_nascimento, Endereco, Cod_turma)
VALUES ('Eduardo Queiroz', '1996-03-22', 'Rua Flores, 29 - Alvorada', 1);



