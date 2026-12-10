<?php

namespace Models;

use Exception;
use PDO;

class Capsule extends Database
{
	private $id_capsule;
	private $titre;
	private $message;
	private $auteur;
	private $date_creation;
	private $date_ouverture;
	private $destinataire;
	private $id_theme;
	
	private $filtre_destinataire = '';
	private $filtre_etat = '';

	public function setFiltreDestinataire($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 50) throw new Exception('Le destinataire doit contenir au maximum 50 caractères.');

		$this->filtre_destinataire = $value;
	}

	public function setFiltreEtat($value)
	{
		if (!\in_array($value, ['', 'scellee', 'ouverte'])) throw new Exception("Cet état n'existe pas.");

		$this->filtre_etat = $value;
	}

	public function getAll()
	{
		$query = "SELECT * FROM capsule c JOIN theme t ON c.id_theme = t.id_theme WHERE 1 ";
		$params = [];

		if ($this->filtre_destinataire !== '') {
			$query .= " AND c.destinataire = :destinataire";
			$params['destinataire'] = $this->filtre_destinataire;
		}
		if ($this->filtre_etat === 'scellee') $query .= " AND c.date_ouverture > CURDATE()";
		if ($this->filtre_etat === 'ouverte') $query .= " AND c.date_ouverture <= CURDATE()";

		$sql = $this->db->prepare($query . " ORDER BY c.date_creation DESC");
		$sql->execute($params);
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getRecipients()
	{
        $sql = $this->db->prepare("SELECT destinataire FROM capsule ORDER BY destinataire");
        $sql->execute();
		return $sql->fetchAll(PDO::FETCH_COLUMN);
	}

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant de la capsule est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id_capsule = (int) $value;
	}
	
	public function getById()
	{
    	$sql = $this->db->prepare("SELECT * FROM capsule c JOIN theme t ON c.id_theme = t.id_theme WHERE id_capsule = :id");
        $sql->bindValue(':id', $this->id_capsule, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function setTitre($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le titre est obligatoire.');
		if (mb_strlen($value) > 100) throw new Exception('Le titre doit contenir au maximum 100 caractères.');

		$this->titre = $value;
	}

	public function setMessage($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le message est obligatoire.');
		if (strlen($value) > 65535) throw new Exception('Le message est trop long.');

		$this->message = $value;
	}

	public function setAuteur($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Votre prénom ou pseudo est obligatoire.');
		if (mb_strlen($value) > 50) throw new Exception('Votre prénom ou pseudo doit contenir au maximum 50 caractères.');
		if (!preg_match("/^[\\p{L} '-]+$/u", $value)) throw new Exception('Votre prénom ou pseudo ne doit contenir que des lettres.');

		$this->auteur = $value;
	}

	public function setDateOuverture($value)
	{
		if ($value === '') throw new Exception("La date d'ouverture est obligatoire.");
		$date = \DateTime::createFromFormat('Y-m-d', $value);
		if (!$date || $date->format('Y-m-d') !== $value) throw new Exception("La date d'ouverture n'est pas valide.");
		if ($value <= date('Y-m-d')) throw new Exception("La date d'ouverture doit être dans le futur.");

		$this->date_ouverture = $value;
	}

	public function setDestinataire($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le destinataire est obligatoire.');
		if (mb_strlen($value) > 50) throw new Exception('Le destinataire doit contenir au maximum 50 caractères.');
		if (!preg_match("/^[\\p{L} '-]+$/u", $value)) throw new Exception('Le destinataire ne doit contenir que des lettres.');

		$this->destinataire = $value;
	}

	public function setIdTheme($value)
	{
		if ($value === '') throw new Exception('Choisissez un thème.');
		if (!ctype_digit($value)) throw new Exception('Le thème ne doit contenir que des chiffres.');
		if (!in_array($value, [1, 2, 3, 4])) throw new Exception("Ce thème n'existe pas.");

		$this->id_theme = (int) $value;
	}

	public function add()
	{
        $sql = $this->db->prepare('INSERT INTO `capsule`(`titre`, `message`, `auteur`, `date_ouverture`, `destinataire`, `id_theme`) VALUES (:titre,:message,:auteur,:date_ouverture,:destinataire,:id_theme)');
        $sql->bindValue(':titre', $this->titre, PDO::PARAM_STR);
        $sql->bindValue(':message', $this->message, PDO::PARAM_STR);
        $sql->bindValue(':auteur', $this->auteur, PDO::PARAM_STR);
        $sql->bindValue(':date_ouverture', $this->date_ouverture, PDO::PARAM_STR);
        $sql->bindValue(':destinataire', $this->destinataire, PDO::PARAM_STR);
        $sql->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);
        return $sql->execute();
	}
	
}