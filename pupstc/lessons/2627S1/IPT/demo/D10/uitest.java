import javax.swing.*;

class Main {
  public static void main(String[] args) {
    JFrame frame = new JFrame("Title");

    JButton button = new JButton("Submit!");
    JButton button2 = new JButton("Right!");

    button.setBounds(400, 200, 300, 100);
    button2.setBounds(450, 200, 100, 100);

    frame.add(button);// adding button in JFrame
    frame.add(button2);// adding button in JFrame

    frame.setSize(900, 500);
    frame.setLayout(null);
    frame.setVisible(true);
  }
}