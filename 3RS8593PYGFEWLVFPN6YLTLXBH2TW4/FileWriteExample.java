import java.io.File;
import java.io.FileWriter;
import java.io.IOException;

public class FileWriteExample {
    public static void main(String[] args) {
        File file = new File("example.txt");

        try {
            if (file.createNewFile()) {
                System.out.println("Arquivo criado: " + file.getName());
            } else {
                System.out.println("O arquivo já existe.");
            }

            try (FileWriter writer = new FileWriter(file)) {
                writer.write("Este é um exemplo de escrita em arquivo em Java.");
            }

            System.out.println("Dados gravados com sucesso.");
        } catch (IOException e) {
            System.out.println("Ocorreu um erro ao criar ou escrever no arquivo.");
            e.printStackTrace();
        }
    }
}
