import java.io.File;

public class DirectoryExample {
    public static void main(String[] args) {
        // Altere o caminho para o diretório que deseja listar.
        File directory = new File(".");

        if (directory.isDirectory()) {
            File[] files = directory.listFiles();

            if (files != null) {
                System.out.println("Conteúdo do diretório:");

                for (File file : files) {
                    System.out.println(
                        (file.isDirectory() ? "[DIR] " : "[ARQ] ") + file.getName()
                    );
                }
            } else {
                System.out.println("Não foi possível acessar o diretório.");
            }
        } else {
            System.out.println("O caminho especificado não é um diretório.");
        }
    }
}
