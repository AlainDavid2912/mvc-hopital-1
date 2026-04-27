<?php
class Medicament extends Model {
    public $code;
    public $designation;
    public $description;
    public $prix;

    public function getAllMedicaments(){
        $requette = $this->db->prepare("SELECT * FROM tbl_medicament");
        $requette->execute([]);
        return $requette->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createMedicament($design, $desc, $prix){
        $this->designation = $design;
        $this->description = $desc;
        $this->prix = $prix;
        $requette = $this->db->prepare("INSERT INTO tbl_medicament
        (designation, description, prix) VALUES(?, ?, ?)");
        $requette->execute([$this->designation, $this->description, $this->prix]);
    }

    public function deleteMedicament($code){
    try {
        $requette = $this->db->prepare("DELETE FROM tbl_medicament WHERE code_medicament = ?");
        return $requette->execute([$code]);
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression : " . $e->getMessage();
        return false;
    }
}

    public function updateMedicament(){
        
    }

}