import java.io.File;

public class FileDeleteExample {
    public static void main(String[] args) {
        File file = new File("example.txt");

        if (file.delete()) {
            System.out.println("Arquivo deletado: " + file.getName());
        } else {
            System.out.println("Não foi possível deletar o arquivo.");
        }
    }
}
