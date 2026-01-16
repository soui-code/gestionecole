 create database gestionecole character set 'UTF8';
 use gestionecole;
 create table annee(
    id_an int(11) not null auto_increment primary key,
    libelle_an int(4) not null unique,
    etat_an int(1) not null default 0
 ) engine = innodb;

 create table type_filiere(
   id_type_fil int(11) not null auto_increment primary key,
   lib_type_fil varchar (255) not null unique 
 ) engine=innodb;

 create table filiere(
   id_fil int(11) not null auto_increment primary key,
   lib_fil varchar (255) not null unique,
   lib_fil_court varchar(20) not null unique,
   type_filiere int (11) not null,
   foreign key(type_filiere) references type_filiere(id_type_fil) on delete cascade
 ) engine=innodb;

  create table statut(
   id_st int(11) not null auto_increment primary key,
   lib_st varchar (20) not null unique
 ) engine=innodb;

 create table scolarite(
   cod_sco int(11) not null auto_increment primary key,
   montant_sco float not null ,
   statut int(11) not null,
   type_filiere int (11) not null,
   niveau int (11) not null,
   annee int (11) not null,
   foreign key(type_filiere) references type_filiere(id_type_fil) on delete cascade,
   foreign key(niveau) references niveau(id_niv) on delete cascade,
   foreign key(annee) references annee(id_an) on delete cascade,
   foreign key(statut) references statut(id_st) on delete cascade
 ) engine=innodb;

 create table niveau(
   id_niv int(11) not null auto_increment primary key,
   lib_niv varchar (255) not null unique,
   lib_niv_court varchar(20) not null unique  
 ) engine=innodb;

 create table semestre(
   id_sem int(11) not null auto_increment primary key,
   lib_sem varchar (255) not null unique
 ) engine=innodb;

 create table fonction(
   id_fonc int(11) not null auto_increment primary key,
   lib_fonc varchar (255) not null unique  
 ) engine=innodb;

 create table matiere(
   id_mat int(11) not null auto_increment primary key,
   lib_mat varchar (255) not null unique,
   lib_mat_court varchar(20),
   coef_mat int (11) not null 
 ) engine=innodb;w

 create table professeur(
   id_prof int(11) not null auto_increment primary key,
   nom_prof varchar (255) not null,
   prenom_prof varchar(20) not null,
   email_prof varchar(20) not null unique,
   tel_prof varchar(12) not null unique,
   password_prof varchar(255) not null
 ) engine=innodb;

 create table etudiant(
   matricule varchar(20) not null  primary key,
   nom_etudiant varchar (255) not null,
   prenom_etudiant varchar(20) not null,
   date_naiss date not null,
   lieu_naiss varchar(255) not null,
   email_etudiant varchar(20) not null unique,
   tel_etudiant varchar(20) not null unique,
   domicile_etudiant varchar(255) not null,
   tel_tuteur varchar(20),
   nom_tuteur varchar(255),
   nom_pere varchar(255),
   nom_mere varchar(255),
   tel_mere varchar(20),
   tel_pere varchar(20),
   profession_pere varchar(255),
   profession_mere varchar(255),
   statut int(11) not null,
   foreign key(statut) references statut(id_st) on delete cascade
 ) engine=innodb;

 create table employe(
   id_emp int(11) not null auto_increment primary key,
   nom_emp varchar (255) not null,
   prenom_emp varchar(20) not null,
   email_emp varchar(20) not null unique,
   tel_emp varchar(12) not null unique,
   password_emp varchar(255) not null,
   fonction int(11) not null,
   foreign key(fonction) references fonction(id_fonc) on delete cascade 
 ) engine=innodb;

 create table classe(
   id_classe int(11) not null auto_increment primary key,
   filiere int (11) not null,
   niveau int(11) not null,
   foreign key(filiere) references filiere(id_fil) on delete cascade,
   foreign key(niveau) references niveau(id_niv) on delete cascade 
 ) engine=innodb;

 create table inscription(
   cod_ins int(11) not null auto_increment primary key,
   etudiant varchar (20) not null,
   annee int(11) not null,
   employe int(11) not null,
   classe int(11) not null,
   foreign key(etudiant) references etudiant(matricule) on delete cascade on update cascade,
   foreign key(annee) references annee(id_an) on delete cascade,
   foreign key(employe) references employe(id_emp) on delete cascade,
   foreign key(classe) references classe(id_classe) on delete cascade
 ) engine=innodb;

 create table versement(
   cod_vers int(11) not null auto_increment primary key,
   employe int (11) not null,
   inscription int (11) not null,
   date_vers datetime not null,
   mont_vers float not null,
   foreign key(employe) references employe(id_emp) on delete cascade,
   foreign key(inscription) references inscription(cod_ins) on delete cascade 
 ) engine=innodb;


 
