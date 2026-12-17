package service;

import java.util.List;
import repository.EntiteRepository;

public class EntiteService<T> {
    private final EntiteRepository<T> repository;

    public EntiteService(EntiteRepository<T> repository) {
        this.repository = repository;
    }

    public void ajouter(T item) {
        repository.save(item);
    }

    public List<T> lister() {
        return repository.findAll();
    }
}