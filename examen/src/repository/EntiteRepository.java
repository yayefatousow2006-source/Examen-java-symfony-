package repository;

import java.util.ArrayList;
import java.util.List;

public class EntiteRepository<T> {
    private final List<T> items = new ArrayList<>();

    public void save(T item) {
        items.add(item);
    }

    public List<T> findAll() {
        return new ArrayList<>(items);
    }
}