<?php

session_start();
function connectDB(){
$pdo = new PDO("mysql:host=localhost;dbname=generateur_de_cv","sio","sio");
if(!$pdo)
    {
        return false;
    }
    else{
        return $pdo;
    }
}


/*function ajoutetudiant($Nom,$Prenom,$Datenaissance,$Email,$Telephone,$IdUser){

$pdo = connectDB();
if(!$pdo){
    return false;
}
else{
$req=" insert into etudiant( Nom,Prenom,Datenaissance,Email,Telephone,IdUser) values ( ?,?,?,?,?,?) ";
$stmt= $pdo->prepare($req);
$reponse= $stmt->execute([$Nom,$Prenom,$Datenaissance,$Email,$Telephone,$IdUser]);

if($reponse){
return $pdo->lastinsertid();
}
else{
    echo"ajout échoué";
}
}
}


function getEtudiant($Idetudiant){
$pdo = connectDB();
if(!$pdo){
    return false;
}
else{


$req= "SELECT * FROM etudiant WHERE Idetudiant = ?";
$stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant]);
    $user=$stmt->fetch(PDO::FETCH_ASSOC);
    if ($user){
        return $user;
    }
        else{
            return false;
        }
    }

}*/







function ajoutcompetence($Nomcompt,$Type,$Niveau){
    $pdo = connectDB();
    if(!$pdo){
        return false;
    }
    else{
    $req= "insert into compétence(Nomcompt,Type,Niveau) values (?,?,?)";
    $stmt= $pdo->prepare($req);
    $reponse= $stmt->execute([$Nomcompt,$Type,$Niveau]);

    if($reponse){
        return $pdo->lastInsertId();
    }

else{
    echo"ajout échoué";
}
}
}


function ajoutexperience($Poste,$Entreprise,$Datedebut,$Datefin,$Duree,$Description,$Idetudiant){
$pdo = connectDB();
    if(!$pdo){
        return false;
    }
    else{
    $req= "insert into exprience(Poste,Entreprise,Datedebut,Datefin,Duree,Description,Idetudiant) values (?,?,?,?,?,?,?)";
    $stmt= $pdo->prepare($req);
    $reponse= $stmt->execute([$Poste,$Entreprise,$Datedebut,$Datefin,$Duree,$Description,$Idetudiant]);

    if($reponse){
        return $reponse;
    }

else{
    echo"ajout échoué";
}
}
}




function ajoutdiplome($Nomdiplome,$Niveau,$Specialite,$Dateobtention,$Etablissement){
$pdo = connectDB();
    if(!$pdo){
        return false;
    }
    else{
$req=" insert into diplome(Nomdiplome,Niveau,Specialite,Dateobtention,Etablissement) values(?,?,?,?,?)";

$stmt= $pdo->prepare($req);
    $reponse= $stmt->execute([$Nomdiplome,$Niveau,$Specialite,$Dateobtention,$Etablissement]);

    if($reponse){
        return $pdo->lastInsertId() ;
    }

else{
    echo"ajout échoué";
}
}
}
    






function verifuser($Email){
   
 $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
        $req= "SELECT * FROM etudiant WHERE Email = ?";
$stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Email]);
    $user=$stmt->fetch(PDO::FETCH_ASSOC);
    if ($user){
        return $user;
    }
        else{
            return false;
        }
    }

}



function ajoutuser($Nom,$Prenom,$Datenaissance,$Email,$Telephone,$description,$Password){

$pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
        $PasswordHash = password_hash($Password, PASSWORD_DEFAULT);
        $req="INSERT INTO etudiant (Nom,Prenom,Datenaissance,Email,Telephone,description,Password) VALUES (?, ?,?,?,?,?)";
    $stmt = $pdo->prepare($req);
    $reponse= $stmt->execute([$Nom,$Prenom,$Datenaissance,$Email,$Telephone,$description,$PasswordHash]);
     if($reponse){
return $pdo->lastInsertId();


    /* return $reponse;*/
     }
     else{
       // echo"aucun compte crée";
       return false;
     }
}
}


function verifLogin($Email, $Password) {
    $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
    $req="SELECT * FROM etudiant WHERE Email = ?";
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
     var_dump($user);
     
    if ($user && password_verify($Password, $user['Password'])) {
      $_SESSION['Idetudiant'] = $user['Idetudiant'];

      if($user['validation']==0){
				if($user['laststep']=="etudiant"){
					header('Location:competence.php');
                    exit;
				}
				else if($user['laststep']=="competence"){
					header('Location:experience.php');
					exit;
				}
				else if($user['laststep']=="experience"){
					header('Location:diplome.php');
                    exit;
				}
                else if($user['laststep']=="diplome"){
                    header('Location:profil.php');
                    exit;
                }
				}
		else{
			header('Location:template.php');
		}
    return true;
    //return $user;
    }

    return false;
}
}






function lieretudiantcompetence($Idetudiant,$Idcompetence){
   
 $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
        $req= "INSERT INTO maitrise (Idetudiant, Idcompetence) VALUES (?, ?)";
$stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant,$Idcompetence]);
return $reponse;
   /* if ($user){
        return $user;
    }
        else{
            return false;
        }*/
    }

}






function lieretudiantdiplome($Idetudiant,$Iddiplome){
   
 $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
        $req= "INSERT INTO possede (Idetudiant, Iddiplome) VALUES (?, ?)";
$stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant,$Iddiplome]);
return $reponse;
   /* if ($user){
        return $user;
    }
        else{
            return false;
        }*/
    }

}


function deconnexion(){
    session_unset();
    session_destroy();
}

function laststep($step){

$pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
        $req="update etudiant set laststep=? where Idetudiant=?";
        $stmt = $pdo->prepare($req);
        $response = $stmt->execute([$step,$_SESSION['Idetudiant']]);
        if($response){
return true;
	}
	// si probleme d'execution
	else{
		return false;
	}
}
}



function getCompetencesByUser($Idetudiant){
    $pdo = connectDB();
    if(!$pdo){
         return false;
    }
    else{
    $req = "SELECT c.*
            FROM compétence c
            JOIN maitrise m ON c.Idcompetence = m.Idcompetence
            WHERE m.Idetudiant = ?";
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant]);
    
    if($reponse){
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
else{
    return false;
}
}
}

function getCompetenceForEdit($Idetudiant,$Idcompetence){
    $pdo = connectDB();
    if(!$pdo){
         return false;
    }
    else{
    $req = "SELECT *
            FROM compétence c
            JOIN maitrise m ON c.Idcompetence = m.Idcompetence
            WHERE m.Idetudiant = ? and m.Idcompetence=?" ;
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant,$Idcompetence]);
    
    if($reponse){
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
else{
    return false;
}
}
}



function modifierCompetence($Nomcompt,$Type, $Niveau, $Idcompetence){
    $pdo = connectDB();
    if(!$pdo) return false;

    $req = "UPDATE compétence 
            SET Nomcompt = ?, Type = ? , Niveau=?
            WHERE Idcompetence = ?";
    $stmt = $pdo->prepare($req);

    return $stmt->execute([$Nomcompt,$Type, $Niveau,$Idcompetence]);
}





function getdiplomesByUser($Idetudiant){
    $pdo = connectDB();
    if(!$pdo){
         return false;
    }
    else{
    $req = "SELECT *
            FROM diplome d
            JOIN possede p ON d.Iddiplome = p.Iddiplome
            WHERE p.Idetudiant = ?";
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant]);
    
    if($reponse){
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
else{
    return false;
}
}
}



function getdiplomeForEdit($Idetudiant,$Iddiplome){
    $pdo = connectDB();
    if(!$pdo){
         return false;
    }
    else{
    $req = "SELECT *
            FROM diplome d
            JOIN possede p ON d.Iddiplome = p.Iddiplome
            WHERE p.Idetudiant = ? and p.Iddiplome=?" ;
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant,$Iddiplome]);
    
    if($reponse){
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
else{
    return false;
}
}
}




function modifierdiplome($Nomdiplome,$Niveau,$Specialite,$Dateobtention,$Etablissement, $Iddiplome){
    $pdo = connectDB();
    if(!$pdo) return false;

    $req = "UPDATE diplome
            SET Nomdiplome = ?, Niveau=?, Specialite=?, Dateobtention=?, Etablissement=?
            WHERE Iddiplome= ?";
    $stmt = $pdo->prepare($req);

    return $stmt->execute([$Nomdiplome,$Niveau,$Specialite,$Dateobtention,$Etablissement, $Iddiplome]);
}




function getexperiencesByUser($Idetudiant){
    $pdo = connectDB();
    if(!$pdo){
         return false;
    }
    else{
    $req = "SELECT *
            FROM exprience 
            WHERE Idetudiant = ?";
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant]);
    
    if($reponse){
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
else{
    return false;
}
}
}



function getexperienceForEdit($Idexperience){
    $pdo = connectDB();
    if(!$pdo){
         return false;
    }
    else{
    $req = "SELECT *
            FROM exprience 
            WHERE Idexperience=?" ;
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idexperience]);
    
    if($reponse){
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
else{
    return false;
}
}
}


function modifierexperience($Poste,$Entreprise,$Datedebut,$Datefin,$Duree,$Description,$Idetudiant,$Idexperience){
    $pdo = connectDB();
    if(!$pdo) return false;

    $req = "UPDATE exprience
            SET Poste = ?, Entreprise=?, Datedebut=?, Datefin=?, Duree=?, Description=?, Idetudiant=?
            WHERE Idexperience= ?";
    $stmt = $pdo->prepare($req);

    return $stmt->execute([$Poste,$Entreprise,$Datedebut,$Datefin,$Duree,$Description,$Idetudiant, $Idexperience]);
}




function getetudiantByUser($Idetudiant){
    $pdo = connectDB();
    if(!$pdo){
         return false;
    }
    else{
    $req = "SELECT *
            FROM etudiant 
            WHERE Idetudiant = ?";
    $stmt = $pdo->prepare($req);
    $reponse=$stmt->execute([$Idetudiant]);
    
    if($reponse){
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
else{
    return false;
}
}
}
?>