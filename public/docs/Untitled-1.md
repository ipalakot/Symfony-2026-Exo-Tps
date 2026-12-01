created: src/Entity/Livre.php 
created: src/Repository/LivreRepository.php 
Entity generated! Now let's add some fields! 
You can always add more fields later manually or by re-running this 
	// New property name (press <return> to stop adding fields): 
	// >: titre 
	// Field type (enter ? to see all types) [string]:
	Field length [255]: 
	// > 
	// Can this field be null in the database (nullable) (yes/no) [no]: 
	// > 
	updated: src/Entity/Livre.php 
	Add another property? Enter the property name (or press <return> to →stop adding fields): 
	// annee 
	Field type (enter ? to see all types) [string]: 
	// > ? 
	Main types 
string 
* 
text 
* 
boolean 
* 
integer (or smallint, bigint) 
* 
float 
* 
Relationships / Associations 
relation (a wizard will help you build the relation) 
* 
ManyToOne 
* 
OneToMany 
* 
ManyToMany 
* 
OneToOne 
* 
Array/Object Types 
array (or simple_array) 
* 
json 
* 
object 
* 
binary 
* 
blob 
* 
Date/Time Types 
datetime (or datetime_immutable) 
* 
datetimetz (or datetimetz_immutable) 
* 
date (or date_immutable) 
* 
time (or time_immutable) 
* 
dateinterval 
* 
Other Types 
json_array 
* 
decimal 
* 
Guid
Field type (enter ? to see all types) [string]: 
> integer 
Can this field be null in the database (nullable) (yes/no) [no]: 
> 
updated: src/Entity/Livre.php 
Add another property? Enter the property name (or press <return> to 
˓→stop adding fields): 
> auteur 
Field type (enter ? to see all types) [string]: 
> relation 
What class should this entity be related to?: 
> Auteur 
What type of relationship is this? 
------------ ------------------------------------------------------- 
˓→------------ 
Type 
Description 
------------ ------------------------------------------------------- 
˓→------------ 
ManyToOne 
Each Livre relates to (has) one Auteur. 
Each Auteur can relate to (can have) many Livre objects 
OneToMany 
Each Livre can relate to (can have) many Auteur 
˓→objects. 
Each Auteur relates to (has) one Livre 
ManyToMany 
Each Livre can relate to (can have) many Auteur 
˓→objects. 
Each Auteur can also relate to (can also have) many 
˓→Livre objects 
OneToOne 
Each Livre relates to (has) exactly one Auteur. 
Each Auteur also relates to (has) exactly one Livre. 
------------ ------------------------------------------------------- 
˓→------------ 
Relation type? [ManyToOne, OneToMany, ManyToMany, OneToOne]: 
> ManyToOne 
Is the Livre.relation property allowed to be null (nullable)? (yes/ 
˓→no) [yes]: 
> no
Do you want to add a new property to Auteur so that you can access/ 
˓→update Livre objects from it - e.g. $auteur->getLivres()? (yes/ 
˓→no) [yes]: 
> yes 
A new property will also be added to the Auteur class so that you 
˓→can access the related Livre objects from it. 
New field name inside Auteur [livres]: 
> 
Do you want to activate orphanRemoval on your relationship? 
A Livre is "orphaned" when it is removed from its related Auteur. 
e.g. $auteur->removeLivre($livre) 
NOTE: If a Livre may change from one Auteur to another, answer "no 
* 
˓→". 
Do you want to automatically delete orphaned App\Entity\Livre 
˓→objects (orphanRemoval)? (yes/no) [no]: 
> no 
