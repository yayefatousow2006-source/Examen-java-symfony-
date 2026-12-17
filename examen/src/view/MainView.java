package view;

import entity.Entite;
import factory.EntiteFactory;
import repository.EntiteRepository;
import service.EntiteService;

public class MainView {
    public static void main(String[] args) {
        EntiteRepository<Entite> repo = new EntiteRepository<>();
        EntiteService<Entite> service = new EntiteService<>(repo);
        service.ajouter(EntiteFactory.creer(1, "Exemple"));
        System.out.println(service.lister());
    }
}