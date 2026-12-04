import javax.swing.*;
import java.awt.event.*;

class Main {
  public static void main(String args[]){
    JFrame frame1 = new JFrame("Test");

    JTextField txtNum1 = new JTextField();
    txtNum1.setBounds(221,124,158,22);

    JTextField txtNum2 = new JTextField();
    txtNum2.setBounds(221,174,158,22);

    JTextField txtSum = new JTextField();
    txtSum.setBounds(221,340,158,22);

    JLabel lblNum1 = new JLabel("Number 1");
    lblNum1.setBounds(221,106,158,22);

    JLabel lblNum2 = new JLabel("Number 2");
    lblNum2.setBounds(221,156,158,22);

    JButton btnAdd = new JButton("Add");
    btnAdd.setBounds(221, 254, 158, 39);

    btnAdd.addActionListener(new ActionListener(){
      public void actionPerformed(ActionEvent e){
        String strNum1 = txtNum1.getText();
        String strNum2 = txtNum2.getText();

        float num1 = Float.parseFloat(strNum1);
        float num2 = Float.parseFloat(strNum2);

        float sum = num1 + num2;
        txtSum.setText(String.valueOf(sum));
      }
    });

    frame1.add(txtNum1);
    frame1.add(txtNum2);
    frame1.add(lblNum1);
    frame1.add(lblNum2);
    frame1.add(btnAdd);
    frame1.add(txtSum);

    frame1.setSize(600, 400);
    frame1.setLayout(null);
    frame1.setVisible(true);

    frame1.repaint();
  }
}