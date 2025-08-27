// Ma hoa bat doi xung RSA

import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Paths;
import java.security.InvalidKeyException;
import java.security.KeyFactory;
import java.security.NoSuchAlgorithmException;
import java.security.PrivateKey;
import java.security.PublicKey;
import java.security.spec.InvalidKeySpecException;
import java.security.spec.PKCS8EncodedKeySpec;
import java.security.spec.X509EncodedKeySpec;

import javax.crypto.BadPaddingException;
import javax.crypto.Cipher;
import javax.crypto.IllegalBlockSizeException;
import javax.crypto.NoSuchPaddingException;

import java.util.Base64;


public class RSAExample {

	public static void main(String[] args) throws NoSuchAlgorithmException, IOException, InvalidKeySpecException, InvalidKeyException, NoSuchPaddingException, IllegalBlockSizeException, BadPaddingException {
		//System.out.print("Hello !");
		KeyFactory kf = KeyFactory.getInstance("RSA");
		
		byte[] bytes = Files.readAllBytes(Paths.get("D:/KeyPair/publicKey"));
		X509EncodedKeySpec pub_ks = new X509EncodedKeySpec(bytes);
		PublicKey publicKey = kf.generatePublic(pub_ks);
	    
		byte[] bytes2 = Files.readAllBytes(Paths.get("D://KeyPair/privateKey"));
		PKCS8EncodedKeySpec priv_ks = new PKCS8EncodedKeySpec(bytes2);
		PrivateKey privateKey = kf.generatePrivate(priv_ks);
		
		
		String message = "Mon hoc Blockchain, mot buoc len thien duong :) !";
		
		byte mahoa[] = mahoa(publicKey, message.getBytes());
		byte giaima[] = giaima(privateKey, mahoa);
		
		System.out.println("Ma hoa: " + Base64.getEncoder().encodeToString(mahoa));
		System.out.println("Giai ma: " + new String(giaima));

	}
	

	public static byte[] mahoa(PublicKey publicKey, byte[] data) throws NoSuchAlgorithmException, NoSuchPaddingException, InvalidKeyException, IllegalBlockSizeException, BadPaddingException {
		Cipher cipher = Cipher.getInstance("RSA");  
        cipher.init(Cipher.ENCRYPT_MODE, publicKey);
        
    	return cipher.doFinal(data);
	}
	
	public static byte[] giaima(PrivateKey privateKey, byte[] data) throws NoSuchAlgorithmException, NoSuchPaddingException, InvalidKeyException, IllegalBlockSizeException, BadPaddingException {

		Cipher cipher = Cipher.getInstance("RSA");
		cipher.init(Cipher.DECRYPT_MODE, privateKey);  
		
		return cipher.doFinal(data);
			
	}
	
	
	/*
	public static void sinhkhoa() {
		try {
	      KeyPairGenerator keyPairGen = KeyPairGenerator.getInstance("RSA");
	      
	      keyPairGen.initialize(2048);
	      KeyPair pair = keyPairGen.generateKeyPair();
	      PublicKey publicKey = pair.getPublic();
	      PrivateKey privKey = pair.getPrivate();
	      
	      
	      FileOutputStream fos_pub = new FileOutputStream("KeyFile/mypub");
	      fos_pub.write(publicKey.getEncoded());
	      fos_pub.close();
	      
	      FileOutputStream fos_priv = new FileOutputStream("KeyFile/mypriv");
	      fos_priv.write(privKey.getEncoded());
	      fos_priv.close();
	      
	      
	      System.out.println("Keys generated");
	      System.out.println("Public key: " + publicKey);
	      System.out.println("Private key: " + privKey);	
			
		} catch (NoSuchAlgorithmException e) {
			// TODO Auto-generated catch block
			e.printStackTrace();
		} catch (IOException e) {
			// TODO Auto-generated catch block
			e.printStackTrace();
		}
	}
	*/



}
