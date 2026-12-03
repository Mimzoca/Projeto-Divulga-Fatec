import java.io.BufferedReader;
import java.io.BufferedWriter;
import java.io.FileReader;
import java.io.FileWriter;
import java.io.IOException;

public class BufferedExample {
    public static void main(String[] args) {
        // Escrevendo no arquivo
        try (BufferedWriter writer =
                     new BufferedWriter(new FileWriter("buffered_example.txt"))) {
            writer.write("Exemplo de escrita com BufferedWriter.");
            writer.newLine();
            writer.write("Outra linha de exemplo.");
            System.out.println("Dados gravados com sucesso.");
        } catch (IOException e) {
            System.out.println("Erro ao escrever no arquivo.");
            e.printStackTrace();
        }

        // Lendo o arquivo
        try (BufferedReader reader =
                     new BufferedReader(new FileReader("buffered_example.txt"))) {
            String line;

            while ((line = reader.readLine()) != null) {
                System.out.println(line);
            }
        } catch (IOException e) {
            System.out.println("Erro ao ler o arquivo.");
            e.printStackTrace();
        }
    }
}
