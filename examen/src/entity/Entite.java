package entity;

import java.util.Objects;

public class Entite {
    private int id;
    private String libelle;

    public Entite() {
    }

    public Entite(int id, String libelle) {
        this.id = id;
        this.libelle = libelle;
    }

    public int getId() {
        return id;
    }

    public void setId(int id) {
        this.id = id;
    }

    public String getLibelle() {
        return libelle;
    }

    public void setLibelle(String libelle) {
        this.libelle = libelle;
    }

    @Override
    public boolean equals(Object o) {
        if (this == o) return true;
        if (!(o instanceof Entite other)) return false;
        return id == other.id && Objects.equals(libelle, other.libelle);
    }

    @Override
    public int hashCode() {
        return Objects.hash(id, libelle);
    }

    @Override
    public String toString() {
        return "Entite{id=" + id + ", libelle='" + libelle + "'}";
    }
}