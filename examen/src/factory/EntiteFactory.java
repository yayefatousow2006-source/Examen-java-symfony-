package factory;

import entity.Entite;

public class EntiteFactory {
    public static Entite creer(int id, String libelle) {
        return new Entite(id, libelle);
    }
}